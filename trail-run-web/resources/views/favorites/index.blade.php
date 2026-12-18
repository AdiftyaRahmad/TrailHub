<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#151c27] leading-tight">
            {{ __('Event Favorit Saya') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-[#f4f9f6] min-h-screen">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-12 space-y-8">

            <div class="flex flex-col gap-1">
                <span class="text-xs font-bold text-[#059669] tracking-widest uppercase">Saved Events</span>
                <h1 class="text-3xl font-black text-[#10241c] tracking-tight">Event Favorit Saya</h1>
                <p class="text-base text-[#3f5249] max-w-2xl mt-1">
                    Simpan event trail run yang ingin Anda ikuti di masa mendatang.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-[#b9eed7]/50 border border-[#9dd1bc] text-[#002117] px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-semibold">
                    <span class="material-symbols-outlined text-[#164a3a]">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($favorites as $fav)
                    @php $event = $fav->event; @endphp
                    @if($event)
                        <article class="flex flex-col bg-white rounded-xl shadow-sm hover:shadow-xl transition-shadow duration-300 group overflow-hidden relative border border-[#dae5e0]">
                            <!-- Favorite Toggle Button -->
                            <form action="{{ route('favorites.toggle', $event) }}" method="POST" class="absolute top-4 right-4 z-20">
                                @csrf
                                <button type="submit" class="w-10 h-10 rounded-full bg-white/90 backdrop-blur-md shadow-md flex items-center justify-center text-[#ba1a1a] hover:scale-110 transition-transform cursor-pointer" title="Hapus dari Favorit">
                                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
                                </button>
                            </form>

                            <!-- Event Image -->
                            <div class="w-full aspect-video relative overflow-hidden bg-[#dce2f3]">
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                                     src="{{ $event->banner_url }}" 
                                     alt="{{ $event->nama_event }}"/>
                            </div>

                            <!-- Content -->
                            <div class="flex flex-col p-6 flex-grow">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">
                                        {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="font-bold text-xl text-[#151c27] mb-2 line-clamp-2 group-hover:text-[#164a3a] transition-colors">
                                    {{ $event->nama_event }}
                                </h3>

                                <div class="flex items-center gap-1.5 text-[#404944] text-xs mb-4 mt-auto">
                                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                                    <span>{{ $event->lokasi }}</span>
                                </div>

                                <!-- Footer / Price -->
                                <div class="flex justify-between items-end pt-4 border-t border-[#c0c9c3]/30 mt-auto">
                                    <div class="flex flex-col">
                                        <span class="text-[11px] text-[#404944] font-semibold">Organizer</span>
                                        <span class="font-semibold text-sm text-[#151c27] truncate max-w-[150px]">
                                            {{ $event->organizer->nama_organizer ?? 'Official' }}
                                        </span>
                                    </div>
                                    <a href="{{ route('events.show', $event) }}" class="bg-[#164a3a] hover:bg-[#003325] text-white font-semibold text-xs px-5 py-2.5 rounded-full transition-all shadow-sm flex items-center gap-1">
                                        <span>Lihat Event</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endif
                @empty
                    <div class="col-span-full bg-white rounded-xl p-12 text-center text-[#404944] border border-[#dae5e0] shadow-sm flex flex-col items-center gap-3">
                        <span class="material-symbols-outlined text-[#404944]/40 text-[48px]">favorite_border</span>
                        <p class="font-medium text-base">Anda belum menambahkan event favorit.</p>
                        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 mt-2 text-xs font-semibold text-white bg-[#164a3a] px-6 py-2.5 rounded-full shadow hover:bg-[#003325] transition-all">
                            <span>Jelajahi Event Sekarang</span>
                            <span class="material-symbols-outlined text-[16px]">explore</span>
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
