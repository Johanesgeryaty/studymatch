<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserSkill extends Model
{
    use HasFactory;

    protected $table = 'user_skills';

    protected $fillable = ['user_id', 'skill_category_id', 'skill_level'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skillCategory()
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }
}
