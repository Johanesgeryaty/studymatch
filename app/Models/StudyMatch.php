<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudyMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = ['user1_id', 'user2_id', 'status'];

    /**
     * User pertama dalam match
     */
    public function user1()
    {
        return $this->belongsTo(User::class, 'user1_id');
    }

    /**
     * User kedua dalam match
     */
    public function user2()
    {
        return $this->belongsTo(User::class, 'user2_id');
    }
}
