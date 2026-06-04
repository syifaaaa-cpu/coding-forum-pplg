<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\Category; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Mulai query diskusi
        $query = Discussion::query()->latest('created_at');

        // 2. Jika user memilih kategori, filter diskusinya
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 3. Ambil data
        $discussions = $query->take(5)->get();

        // 4. Ambil semua kategori untuk ditampilkan di dropdown filter
        $categories = Category::all();

        return view('welcome', compact('discussions', 'categories'));
    }
}
