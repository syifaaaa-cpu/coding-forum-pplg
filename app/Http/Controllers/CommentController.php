<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Discussion;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // 1. Menyimpan komentar baru
    public function store(Request $request, Discussion $discussion)
    {
        // Validasi komentar
        $request->validate([
            'body' => 'required|min:3'
        ]);

        // Simpan komentar
        $discussion->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->body
        ]);

        // Kembali ke halaman sebelumnya
        return back()->with('success', 'Jawaban berhasil dikirim!');
    }

    // 2. Menampilkan form edit
    public function edit(Comment $comment)
    {
        $this->authorize('update', $comment); // Memastikan hanya pemilik yang bisa edit
        return view('comments.edit', compact('comment'));
    }

    // 3. Menyimpan perubahan edit
    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $validated = $request->validate(['body' => 'required']);

        $comment->update($validated);

        return redirect()->route('discussions.show', $comment->discussion)->with('success', 'Komentar diupdate!');
    }

    // 4. Menghapus komentar
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Komentar dihapus!');
    }
    public function like(Comment $comment)
{
    // Cek apakah user sudah pernah like
    $like = $comment->likes()->where('user_id', auth()->id())->first();

    if ($like) {
        $like->delete(); // Jika sudah like, hapus (unlike)
    } else {
        $comment->likes()->create(['user_id' => auth()->id()]); // Jika belum, buat like baru
    }

    return back();
}
}
