<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SkillCategory extends Model
{
    use HasFactory;

    protected $fillable = ['skill_category_name', 'deskripsi'];

    public function userSkills()
    {
        return $this->hasMany(UserSkill::class);
    }
}
