<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiscussionController extends Controller
{
    // 1. Menampilkan halaman form buat diskusi
    public function create()
    {
        return view('discussions.create');
    }

    // 2. Menyimpan diskusi yang diketik user ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|max:255',
            'body'        => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        $request->user()->discussions()->create([
            'title'       => $validated['title'],
            'slug'        => Str::slug($validated['title']),
            'body'        => $validated['body'],
            'category_id' => $validated['category_id'],
        ]);

        return redirect('/')->with('success', 'Diskusi berhasil diposting!');
    }

    // 3. Menampilkan detail diskusi
    public function show(Discussion $discussion)
    {
        // Mengambil diskusi beserta komentar dan user-nya agar tidak error saat dipanggil
        $discussion->load('comments.user');

        return view('discussions.show', compact('discussion'));
    }
}
