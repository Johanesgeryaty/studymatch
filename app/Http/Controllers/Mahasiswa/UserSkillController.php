<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\SkillCategory;
use App\Models\UserSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserSkillController extends Controller
{
    /**
     * Menampilkan halaman input skill
     */
    public function create()
    {
        $skills = SkillCategory::orderBy('skill_category_name')->get();

        return view('mahasiswa.skill.create', compact('skills'));
    }

    /**
     * Menyimpan skill mahasiswa
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'mastery' => 'required|array|min:1',
                'beginner' => 'required|array|min:1',
            ],
            [
                'mastery.required' => 'Minimal pilih 1 skill mastery.',
                'beginner.required' => 'Minimal pilih 1 skill beginner.',
            ],
        );

        // Hindari skill yang sama di dua kategori
        $duplicate = array_intersect($request->mastery, $request->beginner);

        if (count($duplicate) > 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'duplicate' => 'Skill tidak boleh dipilih pada Mastery dan Beginner sekaligus.',
                ]);
        }

        UserSkill::where('user_id', Auth::id())->delete();

        foreach ($request->mastery as $skill) {
            UserSkill::create([
                'user_id' => Auth::id(),
                'skill_category_id' => $skill,
                'skill_level' => 'mastery',
            ]);
        }

        foreach ($request->beginner as $skill) {
            UserSkill::create([
                'user_id' => Auth::id(),
                'skill_category_id' => $skill,
                'skill_level' => 'beginner',
            ]);
        }

        // Panggil Service untuk menghitung ulang skor rekomendasi kompatibilitas antar mahasiswa
        app(\App\Services\MatchRecommendationService::class)->calculateAll();

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Skill berhasil disimpan.');
    }
}
