<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = ['user_id', 'nim', 'university', 'major', 'semester', 'birth_date', 'bio', 'video', 'link', 'foto', 'profile_completed'];

    protected $casts = [
        'birth_date' => 'date',
        'profile_completed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function userSkills()
    {
        return $this->hasMany(UserSkill::class, 'user_id', 'user_id');
    }
}
