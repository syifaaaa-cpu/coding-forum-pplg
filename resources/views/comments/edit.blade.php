<x-app-layout>
    <div class="container mx-auto py-10 px-6 max-w-2xl">
        <div class="bg-white p-8 rounded-xl shadow-sm border">
            <h2 class="text-2xl font-bold mb-6">Edit Komentar Anda</h2>

            <form action="{{ route('comments.update', $comment) }}" method="POST">
                @csrf
                @method('PUT') <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Isi Komentar</label>
                    <textarea name="body" rows="5" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">{{ old('body', $comment->body) }}</textarea>

                    @error('body')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                   <a href="{{ route('discussions.show', $comment->discussion_id) }}" class="text-gray-600 px-6 py-2 hover:underline">
    Batal
</a>
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
