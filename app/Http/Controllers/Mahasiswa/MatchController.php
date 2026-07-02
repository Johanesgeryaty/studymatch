<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\MatchRecommendation;
use App\Models\Swipe;
use App\Models\StudyMatch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatchController extends Controller
{
    /**
     * Halaman Discover — menampilkan rekomendasi pertama
     */
    public function discover()
    {
        $user = Auth::user();
        $recommendation = $this->getNextRecommendationForUser($user);

        return view('mahasiswa.discover.discover', compact('recommendation'));
    }

    /**
     * AJAX — Ambil rekomendasi berikutnya (JSON)
     */
    public function nextRecommendation()
    {
        $user = Auth::user();
        $recommendation = $this->getNextRecommendationForUser($user);

        if (!$recommendation) {
            return response()->json([
                'success' => true,
                'next_user' => null,
            ]);
        }

        $recommendedUser = $recommendation->recommendedUser;
        $mahasiswa = $recommendedUser->mahasiswa;

        return response()->json([
            'success' => true,
            'next_user' => [
                'id' => $recommendedUser->id,
                'name' => $recommendedUser->name,
                'compatibility_score' => $recommendation->compatibility_score,
                'university' => $mahasiswa->university ?? '-',
                'major' => $mahasiswa->major ?? '-',
                'semester' => $mahasiswa->semester ?? '-',
                'foto' => $mahasiswa->foto ? asset('storage/' . $mahasiswa->foto) : null,
            ],
        ]);
    }

    /**
     * Halaman Detail Profil
     */
    public function detail($id)
    {
        $user = Auth::user();
        $targetUser = User::with(['mahasiswa', 'skills.skillCategory'])->findOrFail($id);

        // Ambil compatibility score dari match_recommendations
        $recommendation = MatchRecommendation::where('user_id', $user->id)
            ->where('recommended_user_id', $id)
            ->first();

        $compatibilityScore = $recommendation ? $recommendation->compatibility_score : 0;

        // Pisahkan skills berdasarkan level
        $masterySkills = $targetUser->skills->where('skill_level', 'mastery');
        $beginnerSkills = $targetUser->skills->where('skill_level', 'beginner');

        return view('mahasiswa.discover.detail', compact(
            'targetUser',
            'compatibilityScore',
            'masterySkills',
            'beginnerSkills'
        ));
    }

    /**
     * POST — Like user
     */
    public function like($id)
    {
        $user = Auth::user();

        // Jangan bisa like diri sendiri
        if ($user->id == $id) {
            return response()->json(['success' => false, 'message' => 'Tidak bisa like diri sendiri.'], 400);
        }

        // Cek apakah sudah pernah swipe user ini
        $existingSwipe = Swipe::where('swiper_id', $user->id)
            ->where('target_id', $id)
            ->first();

        if ($existingSwipe) {
            return response()->json(['success' => false, 'message' => 'Sudah pernah melakukan swipe.'], 400);
        }

        // Simpan swipe like
        Swipe::create([
            'swiper_id' => $user->id,
            'target_id' => $id,
            'action' => 'like',
        ]);

        // Cek apakah target sudah pernah like user ini (mutual like)
        $mutualLike = Swipe::where('swiper_id', $id)
            ->where('target_id', $user->id)
            ->where('action', 'like')
            ->exists();

        $isMatch = false;
        $matchId = null;

        if ($mutualLike) {
            // Cek apakah sudah ada match
            $existingMatch = StudyMatch::where(function ($query) use ($user, $id) {
                $query->where('user1_id', $user->id)->where('user2_id', $id);
            })->orWhere(function ($query) use ($user, $id) {
                $query->where('user1_id', $id)->where('user2_id', $user->id);
            })->first();

            if (!$existingMatch) {
                $match = StudyMatch::create([
                    'user1_id' => $user->id,
                    'user2_id' => $id,
                    'status' => 'matched',
                ]);
                $isMatch = true;
                $matchId = $match->id;
            }
        }

        // Ambil rekomendasi berikutnya
        $nextRecommendation = $this->getNextRecommendationForUser($user);
        $nextUser = null;

        if ($nextRecommendation) {
            $nextRecUser = $nextRecommendation->recommendedUser;
            $nextMahasiswa = $nextRecUser->mahasiswa;
            $nextUser = [
                'id' => $nextRecUser->id,
                'name' => $nextRecUser->name,
                'compatibility_score' => $nextRecommendation->compatibility_score,
                'university' => $nextMahasiswa->university ?? '-',
                'major' => $nextMahasiswa->major ?? '-',
                'semester' => $nextMahasiswa->semester ?? '-',
                'foto' => $nextMahasiswa->foto ? asset('storage/' . $nextMahasiswa->foto) : null,
            ];
        }

        return response()->json([
            'success' => true,
            'is_match' => $isMatch,
            'match_id' => $matchId,
            'next_user' => $nextUser,
        ]);
    }

    /**
     * POST — Pass user
     */
    public function pass($id)
    {
        $user = Auth::user();

        // Jangan bisa pass diri sendiri
        if ($user->id == $id) {
            return response()->json(['success' => false, 'message' => 'Tidak bisa pass diri sendiri.'], 400);
        }

        // Cek apakah sudah pernah swipe user ini
        $existingSwipe = Swipe::where('swiper_id', $user->id)
            ->where('target_id', $id)
            ->first();

        if ($existingSwipe) {
            return response()->json(['success' => false, 'message' => 'Sudah pernah melakukan swipe.'], 400);
        }

        // Simpan swipe pass
        Swipe::create([
            'swiper_id' => $user->id,
            'target_id' => $id,
            'action' => 'pass',
        ]);

        // Ambil rekomendasi berikutnya
        $nextRecommendation = $this->getNextRecommendationForUser($user);
        $nextUser = null;

        if ($nextRecommendation) {
            $nextRecUser = $nextRecommendation->recommendedUser;
            $nextMahasiswa = $nextRecUser->mahasiswa;
            $nextUser = [
                'id' => $nextRecUser->id,
                'name' => $nextRecUser->name,
                'compatibility_score' => $nextRecommendation->compatibility_score,
                'university' => $nextMahasiswa->university ?? '-',
                'major' => $nextMahasiswa->major ?? '-',
                'semester' => $nextMahasiswa->semester ?? '-',
                'foto' => $nextMahasiswa->foto ? asset('storage/' . $nextMahasiswa->foto) : null,
            ];
        }

        return response()->json([
            'success' => true,
            'is_match' => false,
            'next_user' => $nextUser,
        ]);
    }

    /**
     * GET — Daftar mutual matches (JSON untuk sidebar)
     */
    public function matches()
    {
        $user = Auth::user();

        $matches = StudyMatch::where('status', 'matched')
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                    ->orWhere('user2_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($match) use ($user) {
                // Ambil user partner (bukan diri sendiri)
                $partnerId = $match->user1_id == $user->id ? $match->user2_id : $match->user1_id;
                $partner = User::with('mahasiswa')->find($partnerId);

                if (!$partner) return null;

                return [
                    'id' => $partner->id,
                    'name' => $partner->name,
                    'university' => $partner->mahasiswa->university ?? '-',
                    'foto' => $partner->mahasiswa->foto ? asset('storage/' . $partner->mahasiswa->foto) : null,
                    'matched_at' => $match->created_at->diffForHumans(),
                ];
            })
            ->filter()
            ->values();

        return response()->json([
            'success' => true,
            'matches' => $matches,
        ]);
    }

    /**
     * GET — Daftar incoming requests (JSON untuk sidebar)
     */
    public function requests()
    {
        $user = Auth::user();

        // User yang sudah Like saya, TAPI saya belum swipe mereka
        $swipedByMeIds = Swipe::where('swiper_id', $user->id)->pluck('target_id')->toArray();

        // Juga exclude yang sudah match
        $matchedIds = StudyMatch::where('status', 'matched')
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                    ->orWhere('user2_id', $user->id);
            })
            ->get()
            ->map(function ($match) use ($user) {
                return $match->user1_id == $user->id ? $match->user2_id : $match->user1_id;
            })
            ->toArray();

        $excludeIds = array_unique(array_merge($swipedByMeIds, $matchedIds));

        $incomingLikes = Swipe::where('target_id', $user->id)
            ->where('action', 'like')
            ->whereNotIn('swiper_id', $excludeIds)
            ->with(['swiper.mahasiswa'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($swipe) {
                $sender = $swipe->swiper;
                if (!$sender) return null;

                return [
                    'id' => $sender->id,
                    'name' => $sender->name,
                    'university' => $sender->mahasiswa->university ?? '-',
                    'foto' => $sender->mahasiswa->foto ? asset('storage/' . $sender->mahasiswa->foto) : null,
                ];
            })
            ->filter()
            ->values();

        return response()->json([
            'success' => true,
            'requests' => $incomingLikes,
        ]);
    }

    /**
     * Helper — Ambil rekomendasi berikutnya yang belum di-swipe
     */
    private function getNextRecommendationForUser($user)
    {
        // IDs yang sudah pernah di-swipe (like/pass)
        $swipedIds = Swipe::where('swiper_id', $user->id)->pluck('target_id')->toArray();

        // IDs yang sudah match
        $matchedIds = StudyMatch::where('status', 'matched')
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                    ->orWhere('user2_id', $user->id);
            })
            ->get()
            ->map(function ($match) use ($user) {
                return $match->user1_id == $user->id ? $match->user2_id : $match->user1_id;
            })
            ->toArray();

        $excludeIds = array_unique(array_merge($swipedIds, $matchedIds, [$user->id]));

        return MatchRecommendation::where('user_id', $user->id)
            ->whereNotIn('recommended_user_id', $excludeIds)
            ->orderBy('compatibility_score', 'desc')
            ->with(['recommendedUser.mahasiswa'])
            ->first();
    }
}
