<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
                @if(auth()->user()->hasAdminRequest())
                    <div class="px-6 pb-4 text-sm text-yellow-700">
                        Permintaan admin Anda sedang menunggu persetujuan. Anda belum bisa masuk sebagai admin sampai disetujui.
                    </div>
                @endif
                @if(auth()->user()->role === 'admin')
                    <div class="px-6 pb-6">
                        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Buka Dashboard Admin</a>
                    </div>
                @endif
                <div class="mt-4">
    <a href="/" class="text-blue-600 hover:underline">← Kembali ke Forum Utama</a>
</div>
            </div>
        </div>
    </div>
</x-app-layout>
