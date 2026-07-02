<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SkillCategory;

class SkillCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            [
                'skill_category_name' => 'Laravel',
                'deskripsi' => 'Framework PHP Laravel',
            ],

            [
                'skill_category_name' => 'Flutter',
                'deskripsi' => 'Framework Mobile Flutter',
            ],

            [
                'skill_category_name' => 'React',
                'deskripsi' => 'React JS',
            ],

            [
                'skill_category_name' => 'Vue JS',
                'deskripsi' => 'Vue Framework',
            ],

            [
                'skill_category_name' => 'UI/UX',
                'deskripsi' => 'Desain Interface',
            ],

            [
                'skill_category_name' => 'Python',
                'deskripsi' => 'Bahasa Pemrograman Python',
            ],

            [
                'skill_category_name' => 'Machine Learning',
                'deskripsi' => 'Artificial Intelligence',
            ],

            [
                'skill_category_name' => 'Java',
                'deskripsi' => 'Bahasa Java',
            ],

            [
                'skill_category_name' => 'Public Speaking',
                'deskripsi' => 'Kemampuan Presentasi',
            ],

            [
                'skill_category_name' => 'Project Management',
                'deskripsi' => 'Manajemen Proyek',
            ],

            [
                'skill_category_name' => 'Database',
                'deskripsi' => 'MySQL PostgreSQL',
            ],

            [
                'skill_category_name' => 'DevOps',
                'deskripsi' => 'Docker Kubernetes CI/CD',
            ],
        ];

        foreach ($skills as $skill) {
            SkillCategory::updateOrCreate(
                [
                    'skill_category_name' => $skill['skill_category_name'],
                ],

                $skill,
            );
        }
    }
}
