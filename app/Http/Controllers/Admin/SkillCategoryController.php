<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillCategory;
use Illuminate\Http\Request;

class SkillCategoryController extends Controller
{
    public function index()
    {
        $skillCategories = SkillCategory::latest()->paginate(10);

        return view('admin.skillcategory.index', compact('skillCategories'));
    }
    public function store(Request $request)
    {
        $request->validate(
            [
                'skill_category_name' => 'required|max:100|unique:skill_categories,skill_category_name',
                'deskripsi' => 'nullable|max:500',
            ],
            [
                'skill_category_name.required' => 'Nama skill wajib diisi.',
                'skill_category_name.unique' => 'Skill sudah tersedia.',
                'skill_category_name.max' => 'Nama skill maksimal 100 karakter.',
                'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
            ],
        );

        SkillCategory::create([
            'skill_category_name' => $request->skill_category_name,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.skill-category.index')->with('success', 'Skill Category berhasil ditambahkan.');
    }

    public function update(Request $request, SkillCategory $skillCategory)
    {
        $request->validate(
            [
                'skill_category_name' => 'required|max:100|unique:skill_categories,skill_category_name,' . $skillCategory->id,
                'deskripsi' => 'nullable|max:500',
            ],
            [
                'skill_category_name.required' => 'Nama skill wajib diisi.',
                'skill_category_name.unique' => 'Nama skill sudah digunakan.',
                'skill_category_name.max' => 'Nama skill maksimal 100 karakter.',
                'deskripsi.max' => 'Deskripsi maksimal 500 karakter.',
            ],
        );

        $skillCategory->update([
            'skill_category_name' => $request->skill_category_name,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.skill-category.index')->with('success', 'Skill Category berhasil diperbarui.');
    }

    public function destroy(SkillCategory $skillCategory)
    {
        $skillName = $skillCategory->skill_category_name;

        $skillCategory->delete();

        return redirect()
            ->route('admin.skill-category.index')
            ->with('success', "Skill Category '{$skillName}' berhasil dihapus.");
    }
}
