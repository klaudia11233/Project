<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'title',
        'images',
        'background_music_url',
        'background_music_file',
        'user_id',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'images' => 'array',
    ];

    public function likes()
    {
        return $this->belongsToMany(User::class, 'user_likes')
        ->withTimestamps();
    }
}
