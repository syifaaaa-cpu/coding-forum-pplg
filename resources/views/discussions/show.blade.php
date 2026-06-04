<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $discussion->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <main class="container mx-auto py-10 px-6 max-w-3xl">
        <a href="{{ route('welcome') }}" class="text-blue-600 hover:underline mb-4 block">← Kembali ke Forum</a>

        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h1 class="text-3xl font-bold text-gray-900">{{ $discussion->title }}</h1>
            <p class="text-gray-600 mt-4 leading-relaxed">{{ $discussion->body }}</p>
        </div>

        <div class="mt-8">
            <h3 class="text-xl font-bold mb-4">Jawaban ({{ $discussion->comments->count() }})</h3>
           @foreach($discussion->comments as $comment)
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-4">
        <p class="font-bold text-sm text-blue-600">{{ $comment->user->name }}</p>
        <p class="text-gray-700 mt-1">{{ $comment->body }}</p>

        <div class="mt-3 flex items-center gap-4">

            <form action="{{ route('comments.like', $comment) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-sm {{ $comment->likes->where('user_id', auth()->id())->count() > 0 ? 'text-blue-700 font-bold' : 'text-gray-500' }} hover:text-blue-600">
                    👍 {{ $comment->likes->count() }} Like
                </button>
            </form>

            @can('update', $comment)
                <a href="{{ route('comments.edit', $comment) }}" class="text-sm text-yellow-600 hover:underline">Edit</a>
            @endcan

            @can('delete', $comment)
                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                </form>
            @endcan
        </div>
    </div>
@endforeach
        </div>

        @auth
            <div class="mt-8">
                <h4 class="font-bold mb-2">Tulis Jawabanmu:</h4>
                <form action="{{ route('comments.store', $discussion) }}" method="POST">
                    @csrf
                    <textarea name="body" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-blue-500" required></textarea>
                    <button type="submit" class="mt-2 bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700">
                        Kirim Jawaban
                    </button>
                </form>
            </div>
        @else
            <p class="mt-8 text-gray-500">Silakan <a href="{{ route('login') }}" class="text-blue-600 font-bold">Login</a> untuk ikut berdiskusi.</p>
        @endauth
    </main>
</body>
</html>
