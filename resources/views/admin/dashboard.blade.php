<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm text-gray-500">Pengunjung Hari Ini</h3>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $todayVisitors }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm text-gray-500">Total Sesi</h3>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $totalVisitors }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm text-gray-500">Total Komentar</h3>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $totalComments }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm text-gray-500">Total Pengguna</h3>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $totalUsers }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Permintaan Admin Baru</h3>
                            <p class="text-sm text-gray-500">Admin lama dapat menyetujui atau menolak permintaan ini.</p>
                        </div>
                    </div>

                    @if ($pendingAdmins->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Register</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($pendingAdmins as $pending)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pending->name }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pending->email }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $pending->created_at->format('d M Y H:i') }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium flex gap-2 justify-end">
                                                <form action="{{ route('admin.users.approve', $pending) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900">Setuju</button>
                                                </form>
                                                <form action="{{ route('admin.users.reject', $pending) }}" method="POST" onsubmit="return confirm('Yakin menolak permintaan admin ini?');">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Tolak</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-gray-600">
                            Tidak ada permintaan admin baru.
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Komentar Terbaru</h3>
                            <p class="text-sm text-gray-500">Lihat semua pesan yang dikirim oleh pengguna.</p>
                        </div>
                    </div>

                    @if ($comments->count())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengirim</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diskusi</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($comments as $comment)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ optional($comment->user)->name ?? 'Tidak Diketahui' }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ optional($comment->discussion)->title ?? 'Diskusi tidak ditemukan' }}
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-700">
                                                {{ \Illuminate\Support\Str::limit($comment->body, 80) }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $comment->created_at->format('d M Y H:i') }}
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium flex gap-2 justify-end">
                                                <a href="{{ route('comments.edit', $comment) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                                <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komentar ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $comments->links() }}
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-gray-600">
                            Belum ada komentar untuk ditampilkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
