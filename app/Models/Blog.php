<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'category',
        'author',
        'image',
        'content',
        'is_active',
        'views',
    ];

    public function comments()
    {
        return $this->hasMany(BlogComment::class)->whereNull('parent_id')->with(['user', 'replies'])->latest();
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
