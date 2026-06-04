<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    protected $fillable = ['title', 'slug', 'body', 'user_id', 'category_id'];

    // Relasi ke tabel categories
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke tabel comments yang baru saja kita buat
    public function comments()
    {
        return $this->hasMany(\App\Models\Comment::class);
    }
}
