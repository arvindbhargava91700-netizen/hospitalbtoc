<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = [
        'blog_id',
        'user_id',
        'parent_id',
        'comment',
        'media_path',
        'media_type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(BlogComment::class, 'parent_id')->with(['user', 'replies'])->latest();
    }
}
