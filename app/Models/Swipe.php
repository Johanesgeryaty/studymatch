<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Swipe extends Model
{
    use HasFactory;

    protected $table = 'swipes';

    protected $fillable = ['swiper_id', 'target_id', 'action'];

    /**
     * User yang melakukan swipe
     */
    public function swiper()
    {
        return $this->belongsTo(User::class, 'swiper_id');
    }

    /**
     * User yang menjadi target swipe
     */
    public function target()
    {
        return $this->belongsTo(User::class, 'target_id');
    }
}
