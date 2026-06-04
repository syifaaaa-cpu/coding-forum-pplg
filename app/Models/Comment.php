<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    public function likes()
{
    return $this->hasMany(Like::class);
}
    // Tambahkan baris ini
    protected $fillable = [
        'user_id',
        'body',
        'discussion_id', // Pastikan ini juga ada jika diperlukan
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function discussion()
{
    return $this->belongsTo(Discussion::class);
}
}
