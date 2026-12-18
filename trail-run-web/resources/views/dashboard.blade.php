<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-[#151c27] leading-tight">
            {{ __('Pendaftaran Saya') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8 bg-[#f4f9f6] min-h-screen">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-12 space-y-6 sm:space-y-8">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-bold text-[#059669] tracking-widest uppercase">Dashboard Peserta</span>
                <h1 class="text-3xl font-black text-[#10241c] tracking-tight">Pendaftaran & Tiket Saya</h1>
                <p class="text-base text-[#3f5249] max-w-2xl mt-1">
                    Pantau status pendaftaran, selesaikan pembayaran, dan akses E-Ticket QR Anda di sini.
                </p>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] flex flex-col gap-1">
                    <span class="text-xs font-bold text-[#3f5249] uppercase">Total Events</span>
                    <span class="text-3xl font-black text-[#164a3a]">{{ $registrations->count() }}</span>
                </div>
                <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] flex flex-col gap-1">
                    <span class="text-xs font-bold text-[#3f5249] uppercase">Confirmed (Lunas)</span>
                    <span class="text-3xl font-black text-[#164a3a]">{{ $registrations->whereIn('status', ['paid', 'confirmed'])->count() }}</span>
                </div>
                <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] flex flex-col gap-1">
                    <span class="text-xs font-bold text-[#3f5249] uppercase">Pending Pay</span>
                    <span class="text-3xl font-black text-[#059669]">{{ $registrations->where('status', 'pending')->count() }}</span>
                </div>
                <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] flex flex-col gap-1">
                    <span class="text-xs font-bold text-[#3f5249] uppercase">Checked-In</span>
                    <span class="text-3xl font-black text-[#164a3a]">
                        {{ $registrations->filter(fn($r) => optional($r->ticket)->status === 'checked_in')->count() }}
                    </span>
                </div>
            </div>

            <!-- Registration List matching Stitch Cards -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between pb-2 border-b border-[#c0c9c3]/30 hidden md:flex text-xs font-semibold text-[#404944]">
                    <span class="w-2/5">Event Details</span>
                    <span class="w-1/5 text-center">Category</span>
                    <span class="w-1/5 text-center">Date</span>
                    <span class="w-1/5 text-right">Status & Action</span>
                </div>

                @forelse($registrations as $reg)
                    <div class="smooth-card group bg-white hover:bg-[#ebf5ef]/50 rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] flex flex-col md:flex-row md:items-center gap-4 relative overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 {{ $reg->status == 'paid' || $reg->status == 'confirmed' ? 'bg-[#003325]' : ($reg->status == 'expired' ? 'bg-red-600' : 'bg-[#059669]') }}"></div>
                        
                        <div class="flex items-start md:items-center gap-4 w-full md:w-2/5">
                            <div class="w-16 h-16 rounded-lg bg-[#dce2f3] overflow-hidden shrink-0">
                                <img class="w-full h-full object-cover" 
                                     src="{{ optional($reg->eventCategory->event)->banner_url ?? asset('images/rinjani.jpg') }}" 
                                     alt="Event Banner">
                            </div>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-bold text-lg text-[#151c27] group-hover:text-[#164a3a] transition-colors">
                                    {{ $reg->eventCategory->event->nama_event ?? 'Trail Run Event' }}
                                </h3>
                                <div class="flex items-center gap-1 text-[#404944] text-xs">
                                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                                    <span>{{ $reg->eventCategory->event->lokasi ?? 'Indonesia' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 md:w-3/5 justify-between">
                            <div class="flex flex-col gap-1 md:w-1/3 md:text-center">
                                <span class="text-xs text-[#404944] md:hidden">Category</span>
                                <span class="font-semibold text-sm text-[#151c27]">
                                    {{ $reg->eventCategory->nama_kategori ?? '-' }} ({{ $reg->eventCategory->jarak ?? '' }}K)
                                </span>
                            </div>
                            
                            <div class="flex flex-col gap-1 md:w-1/3 md:text-center">
                                <span class="text-xs text-[#404944] md:hidden">Date</span>
                                <span class="text-sm text-[#151c27]">
                                    {{ \Carbon\Carbon::parse(optional($reg->eventCategory->event)->tanggal_mulai ?? now())->format('d M Y') }}
                                </span>
                            </div>

                            <div class="flex flex-col items-end gap-2 md:w-1/3">
                                @if($reg->status == 'paid' || $reg->status == 'confirmed')
                                    <span class="inline-flex items-center gap-1 bg-[#003325] text-white px-3 py-1 rounded-full text-xs font-semibold shadow-sm">
                                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                        LUNAS (PAID)
                                    </span>
                                    <a href="{{ route('tickets.show', $reg->kode_pendaftaran) }}" class="text-xs font-bold text-[#164a3a] hover:underline flex items-center gap-1">
                                        <span>Lihat E-Ticket</span>
                                        <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                    </a>
                                @elseif($reg->status == 'expired')
                                    <span class="inline-flex items-center gap-1 bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold shadow-sm border border-red-200">
                                        <span class="material-symbols-outlined text-[14px]">cancel</span>
                                        EXPIRED
                                    </span>
                                    <a href="{{ route('events.show', $reg->eventCategory->event_id ?? '') }}" class="text-xs font-bold text-[#164a3a] hover:underline flex items-center gap-1">
                                        <span>Daftar Ulang</span>
                                        <span class="material-symbols-outlined text-[14px]">refresh</span>
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-[#d1fae5] text-[#065f46] px-3 py-1 rounded-full text-xs font-bold shadow-xs">
                                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                                        Pending Pay
                                    </span>
                                    <div class="flex flex-col items-end gap-1">
                                        <a href="{{ route('checkout.show', $reg->kode_pendaftaran) }}" class="text-xs font-bold text-[#164a3a] hover:underline flex items-center gap-1">
                                            <span>Bayar Sekarang</span>
                                            <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                        </a>
                                        <a href="{{ route('checkout.check-status', $reg->kode_pendaftaran) }}" class="text-[11px] font-semibold text-[#059669] hover:underline flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[12px]">sync</span>
                                            <span>Verifikasi Pembayaran</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-xl p-12 text-center shadow-sm border border-[#dae5e0]">
                        <p class="text-[#404944] font-medium">Anda belum mendaftar di event trail run manapun.</p>
                        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 mt-4 text-xs font-semibold text-white bg-[#164a3a] px-6 py-2.5 rounded-full shadow hover:bg-[#003325] transition-all">
                            <span>Jelajahi Event Now</span>
                            <span class="material-symbols-outlined text-[16px]">explore</span>
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
