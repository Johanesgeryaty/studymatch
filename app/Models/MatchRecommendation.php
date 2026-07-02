<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MatchRecommendation extends Model
{
    use HasFactory;

    protected $table = 'match_recommendations';

    protected $fillable = ['user_id', 'recommended_user_id', 'compatibility_score', 'status'];

    /**
     * User yang menerima rekomendasi
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * User yang direkomendasikan
     */
    public function recommendedUser()
    {
        return $this->belongsTo(User::class, 'recommended_user_id');
    }
}
