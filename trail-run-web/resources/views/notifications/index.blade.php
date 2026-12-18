<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight">
            {{ __('Notifikasi Saya') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-[#f4f9f6] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex justify-between items-center">
                <span class="text-sm text-[#3f5249]">Semua notifikasi transaksi & event Anda</span>
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-[#164a3a] hover:text-[#059669] hover:underline cursor-pointer">Tandai Semua Dibaca</button>
                </form>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-[#cde0d5] divide-y divide-[#cde0d5]/50">
                @forelse($notifications as $notif)
                    <div class="py-4 flex justify-between items-center {{ $notif->status_baca ? 'opacity-60' : 'font-bold' }}">
                        <div>
                            <h4 class="text-base text-gray-900 mb-1">{{ $notif->judul }}</h4>
                            <p class="text-xs text-gray-600 font-normal leading-relaxed">{{ $notif->pesan }}</p>
                            <span class="text-[10px] text-gray-400 font-normal mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                        @if(!$notif->status_baca)
                            <form action="{{ route('notifications.read', $notif) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-xs text-emerald-700 font-bold hover:underline">Tandai Dibaca</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="py-12 text-center text-gray-500">Belum ada notifikasi.</div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
