<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Sharing Coding</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">

    <nav class="bg-white border-b border-gray-200 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">CodingForum</h1>
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:text-blue-600">Login</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Register</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

   <div class="relative bg-cover bg-center py-20 px-6 text-center rounded-xl overflow-hidden"
     style="background-image: url('{{ asset('images/forum.jpg') }}');">

    <div class="absolute inset-0 bg-black opacity-60"></div>

    <div class="relative z-10 text-white">
        <h1 class="text-4xl font-extrabold mb-2">Forum Sharing Coding PPLG</h1>
        <p class="text-lg">Platform diskusi terpadu untuk berbagi solusi, belajar coding, dan tumbuh bersama dalam lingkungan belajar yang suportif.</p>
    </div>
</div>

    <main class="container mx-auto py-12 px-6 max-w-4xl">

        <form action="{{ route('welcome') }}" method="GET" class="flex gap-4 items-center mb-8 bg-white p-4 rounded-lg shadow-sm border border-gray-200">
            <div>
                <label class="font-bold text-gray-700 mr-2">Kategori:</label>
                <select name="category" class="border-gray-300 rounded-md">
                    <option value="">Semua</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-pink-700 transition">
                TERAPKAN
            </button>
        </form>

        <div class="flex justify-between items-center mb-8">
            <h3 class="text-2xl font-bold">Diskusi Terbaru</h3>
            @auth
                <a href="{{ route('discussions.create') }}"
                   class="px-6 py-3 bg-green-600 text-white font-bold rounded-lg shadow-lg hover:bg-green-700 transition duration-300">
                   + Buat Diskusi Baru
                </a>
            @endauth
        </div>

        <div class="grid gap-6">
            @forelse($discussions as $discussion)
                <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition">
                    <span class="inline-block px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full mb-2">
                        {{ $discussion->category->name ?? 'Tanpa Kategori' }}
                    </span>

                    <h4 class="text-xl font-semibold text-blue-800">{{ $discussion->title }}</h4>
                    <p class="text-gray-600 mt-2">{{ Str::limit($discussion->body, 150) }}</p>

                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-sm text-gray-400">Dibuat pada: {{ $discussion->created_at->format('d M Y') }}</span>
                       <a href="{{ route('discussions.show', $discussion->id) }}" class="text-blue-600 font-medium hover:underline">
                    Baca Selengkapnya →
                   </a>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center bg-white rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Belum ada diskusi untuk kategori ini.</p>
                </div>
            @endforelse
        </div>
    </main>
@include('layouts.footer')
</body>
</html>
