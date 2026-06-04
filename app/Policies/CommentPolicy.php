<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Comment $comment): bool
    {
        // Pemilik komentar dan admin dapat mengupdate
        return $user->id === $comment->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Comment $comment): bool
    {
        // Pemilik komentar dan admin dapat menghapus
        return $user->id === $comment->user_id || $user->role === 'admin';
    }

    // Fungsi lainnya bisa dibiarkan false atau dihapus jika tidak digunakan
}
