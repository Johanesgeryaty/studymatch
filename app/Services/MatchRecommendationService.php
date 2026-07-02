<?php

namespace App\Services;

use App\Models\User;
use App\Models\MatchRecommendation;
use Illuminate\Support\Facades\DB;

class MatchRecommendationService
{
    /**
     * Hitung dan perbarui skor kompatibilitas antar semua mahasiswa.
     *
     * @return void
     */
    public function calculateAll(): void
    {
        // Menggunakan Database Transaction untuk memastikan integritas data saat menyimpan rekomendasi
        DB::transaction(function () {
            // Langkah 1: Eager load data mahasiswa beserta skillnya untuk mencegah N+1 query
            $users = User::where('role', 'mahasiswa')
                ->whereHas('mahasiswa', function ($query) {
                    $query->where('profile_completed', true);
                })
                ->with(['skills'])
                ->get();

            // Langkah 2: Lakukan perbandingan silang antar seluruh mahasiswa
            $users->each(function ($userA) use ($users) {
                // Ambil daftar skill User A berdasarkan levelnya
                $masteryA = $userA->skills->where('skill_level', 'mastery')->pluck('skill_category_id')->toArray();
                $beginnerA = $userA->skills->where('skill_level', 'beginner')->pluck('skill_category_id')->toArray();
                
                // Kumpulan seluruh id skill yang dimiliki User A
                $allSkillsA = array_merge($masteryA, $beginnerA);

                $users->each(function ($userB) use ($userA, $masteryA, $beginnerA, $allSkillsA) {
                    // Jangan bandingkan user dengan dirinya sendiri
                    if ($userA->id === $userB->id) {
                        return;
                    }

                    // Ambil daftar skill User B berdasarkan levelnya
                    $masteryB = $userB->skills->where('skill_level', 'mastery')->pluck('skill_category_id')->toArray();
                    $beginnerB = $userB->skills->where('skill_level', 'beginner')->pluck('skill_category_id')->toArray();
                    
                    // Kumpulan seluruh id skill yang dimiliki User B
                    $allSkillsB = array_merge($masteryB, $beginnerB);

                    // 1. Hitung irisan skill untuk setiap business rule
                    // Rule 1: Skill Mastery User A sama dengan Skill Beginner User B (+40 poin)
                    $rule1Count = count(array_intersect($masteryA, $beginnerB));

                    // Rule 2: Skill Beginner User A sama dengan Skill Mastery User B (+40 poin)
                    $rule2Count = count(array_intersect($beginnerA, $masteryB));

                    // Rule 3: Skill Mastery User A sama dengan Skill Mastery User B (+15 poin)
                    $rule3Count = count(array_intersect($masteryA, $masteryB));

                    // Rule 4: Skill Beginner User A sama dengan Skill Beginner User B (+5 poin)
                    $rule4Count = count(array_intersect($beginnerA, $beginnerB));

                    // 2. Hitung total raw score
                    $rawScore = ($rule1Count * 40) + ($rule2Count * 40) + ($rule3Count * 15) + ($rule4Count * 5);

                    // 3. Normalisasi agar berada dalam rentang 0-100 menggunakan Union-based Max Score Normalization
                    // Himpunan gabungan (Union) skill unik dari kedua user
                    $unionSkills = array_unique(array_merge($allSkillsA, $allSkillsB));
                    $unionCount = count($unionSkills);

                    // Skor maksimal teoritis jika semua skill di dalam union saling melengkapi (sempurna +40 poin per skill)
                    $maxPossibleScore = $unionCount * 40;

                    // Hitung compatibility score dalam persentase (0 - 100)
                    $compatibilityScore = $maxPossibleScore > 0 
                        ? (int) round(($rawScore / $maxPossibleScore) * 100)
                        : 0;

                    // 4. Simpan atau perbarui hasil rekomendasi ke tabel match_recommendations
                    MatchRecommendation::updateOrCreate(
                        [
                            'user_id' => $userA->id,
                            'recommended_user_id' => $userB->id,
                        ],
                        [
                            'compatibility_score' => $compatibilityScore,
                            'status' => 'pending',
                        ]
                    );
                });
            });
        });
    }
}
