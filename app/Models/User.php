<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'google_id', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class);
    }

    public function skills()
    {
        return $this->hasMany(UserSkill::class);
    }

    public function recommendations()
    {
        return $this->hasMany(MatchRecommendation::class, 'user_id');
    }

    public function swipesAsSender()
    {
        return $this->hasMany(Swipe::class, 'swiper_id');
    }

    public function swipesAsTarget()
    {
        return $this->hasMany(Swipe::class, 'target_id');
    }

    public function matchesAsUser1()
    {
        return $this->hasMany(StudyMatch::class, 'user1_id');
    }

    public function matchesAsUser2()
    {
        return $this->hasMany(StudyMatch::class, 'user2_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }
}
