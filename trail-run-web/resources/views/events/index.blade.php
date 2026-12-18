<x-app-layout>
    <div class="flex flex-col w-full">
        <!-- Header Area from Stitch 02-event-catalog -->
        <section class="w-full px-6 sm:px-12 py-24 sm:py-32 flex flex-col items-center justify-center relative overflow-hidden bg-[#0a231d]">
            <!-- High-Resolution Background Photo (images/trail.jpg) focused on top section -->
            <div class="absolute inset-0 w-full h-full bg-cover bg-[center_top_10%] opacity-85 transition-transform duration-[10s] ease-out" 
                 style="background-image: url('{{ asset('images/trail.jpg') }}')"></div>
            <!-- Dynamic Dark Gradient Overlay for Contrast -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#0a231d] via-[#0a231d]/50 to-black/30"></div>
            
            <div class="max-w-4xl w-full flex flex-col items-center gap-4 text-center z-10 relative">
                <h1 class="animate-fade-up text-3xl sm:text-5xl lg:text-6xl font-black text-white drop-shadow-lg tracking-tight leading-tight">Explore Trail Run Events</h1>
                <p class="animate-fade-up animate-delay-100 text-sm sm:text-base text-gray-100 max-w-2xl font-medium drop-shadow-md">
                    Discover the world's most challenging and breathtaking trail running events. From coastal paths to alpine ascents.
                </p>

                <!-- Search Bar -->
                <form action="{{ route('events.index') }}" method="GET" class="animate-fade-up animate-delay-200 w-full max-w-2xl mt-3 relative shadow-2xl rounded-2xl sm:rounded-full bg-white/95 backdrop-blur-md flex flex-col sm:flex-row items-center p-2 sm:pr-2 gap-2 group transition-all hover:bg-white focus-within:bg-white border border-white/40">
                    <div class="relative w-full flex items-center">
                        <span class="material-symbols-outlined absolute left-4 sm:left-6 text-[#164a3a]">search</span>
                        <input name="search" value="{{ request('search') }}" class="w-full bg-transparent py-3 sm:py-4 pl-12 sm:pl-16 pr-4 text-sm text-[#151c27] focus:outline-none rounded-full placeholder:text-gray-400 border-none ring-0 font-medium" placeholder="Cari event trail run..." type="text"/>
                    </div>
                    <button type="submit" class="w-full sm:w-auto bg-[#164a3a] hover:bg-[#003325] text-white font-bold text-xs px-7 py-3 rounded-xl sm:rounded-full transition-all transform hover:scale-105 active:scale-95 shadow-md">Search</button>
                </form>

            </div>
        </section>

        <!-- Filter & Sort Bar -->
        <section class="w-full px-4 sm:px-8 lg:px-12 py-3.5 bg-white/95 backdrop-blur-md border-b border-[#cde0d5] sticky top-16 sm:top-20 z-40 shadow-xs">
            <form action="{{ route('events.index') }}" method="GET" class="max-w-[1280px] mx-auto flex flex-wrap items-center justify-between gap-3">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <!-- Filters -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 md:pb-0 w-full md:w-auto text-xs">
                    <span class="font-bold text-[#3f5249] mr-1 hidden md:inline">Filter:</span>

                    <select name="lokasi" onchange="this.form.submit()" class="px-3.5 py-2 rounded-full bg-[#ebf5ef] hover:bg-[#d8ede2] border border-[#cde0d5] text-[#10241c] font-semibold text-xs focus:border-[#164a3a] focus:ring-[#9dd1bc] cursor-pointer">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations ?? [] as $loc)
                            <option value="{{ $loc }}" {{ request('lokasi') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>

                    <select name="distance" onchange="this.form.submit()" class="px-3.5 py-2 rounded-full bg-[#ebf5ef] hover:bg-[#d8ede2] border border-[#cde0d5] text-[#10241c] font-semibold text-xs focus:border-[#164a3a] focus:ring-[#9dd1bc] cursor-pointer">
                        <option value="">Semua Jarak</option>
                        <option value="short" {{ request('distance') === 'short' ? 'selected' : '' }}>Short (≤ 15K)</option>
                        <option value="medium" {{ request('distance') === 'medium' ? 'selected' : '' }}>Medium (16K - 50K)</option>
                        <option value="ultra" {{ request('distance') === 'ultra' ? 'selected' : '' }}>Ultra (> 50K)</option>
                    </select>

                    <select name="price" onchange="this.form.submit()" class="px-3.5 py-2 rounded-full bg-[#ebf5ef] hover:bg-[#d8ede2] border border-[#cde0d5] text-[#10241c] font-semibold text-xs focus:border-[#164a3a] focus:ring-[#9dd1bc] cursor-pointer">
                        <option value="">Semua Harga</option>
                        <option value="under_500k" {{ request('price') === 'under_500k' ? 'selected' : '' }}>< Rp 500rb</option>
                        <option value="500k_1500k" {{ request('price') === '500k_1500k' ? 'selected' : '' }}>Rp 500rb - 1.5jt</option>
                        <option value="above_1500k" {{ request('price') === 'above_1500k' ? 'selected' : '' }}>> Rp 1.5jt</option>
                    </select>

                    @if(request()->hasAny(['search', 'lokasi', 'distance', 'price', 'sort']))
                        <a href="{{ route('events.index') }}" class="px-3.5 py-2 rounded-full bg-[#d8ede2] hover:bg-[#c7e3d4] text-[#164a3a] font-bold whitespace-nowrap transition-colors">
                            Reset
                        </a>
                    @endif
                </div>

                <!-- Sorting -->
                <div class="flex items-center gap-2 w-full md:w-auto justify-end text-xs">
                    <span class="font-semibold text-[#3f5249]">Urutkan:</span>
                    <select name="sort" onchange="this.form.submit()" class="px-3.5 py-2 rounded-full bg-[#ebf5ef] hover:bg-[#d8ede2] border border-[#cde0d5] font-bold text-[#164a3a] text-xs focus:border-[#164a3a] focus:ring-[#9dd1bc] cursor-pointer">
                        <option value="terdekat" {{ request('sort', 'terdekat') === 'terdekat' ? 'selected' : '' }}>Tanggal Terdekat</option>
                        <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Paling Baru</option>
                        <option value="termurah" {{ request('sort') === 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                    </select>
                </div>
            </form>
        </section>

        <!-- Event Grid -->
        <section class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-12 py-10 sm:py-12 flex-grow">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @forelse ($events as $event)
                    <article data-reveal data-reveal-delay="{{ ($loop->index % 3) * 100 }}" class="smooth-card flex flex-col bg-white rounded-2xl shadow-sm hover:shadow-xl group overflow-hidden relative border border-[#dae5e0]">
                        <!-- Badges & Favorite Button -->
                        <div class="absolute top-4 left-4 right-4 z-10 flex justify-between items-center">
                            <div class="flex gap-2">
                                <span class="bg-white/90 backdrop-blur-sm text-[#164a3a] font-bold text-[11px] px-3 py-1 rounded-full shadow-xs">
                                    {{ $event->organizer->nama_organizer ?? 'Official' }}
                                </span>
                            </div>
                            @auth
                                @php
                                    $isFav = \App\Models\Favorite::where('user_id', auth()->id())->where('event_id', $event->id)->exists();
                                @endphp
                                <form action="{{ route('favorites.toggle', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-9 h-9 rounded-full bg-white/90 backdrop-blur-md shadow-md flex items-center justify-center text-[#ba1a1a] hover:scale-110 transition-transform cursor-pointer" title="{{ $isFav ? 'Hapus dari Favorit' : 'Tambah ke Favorit' }}">
                                        <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' {{ $isFav ? 1 : 0 }};">favorite</span>
                                    </button>
                                </form>
                            @endauth
                        </div>

                        <!-- Image -->
                        <div class="w-full aspect-video relative overflow-hidden bg-[#d8ede2]">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                                 src="{{ $event->banner_url }}" 
                                 alt="{{ $event->nama_event }}"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-black/15"></div>
                            <div class="absolute bottom-3 left-4 right-4 flex gap-1.5 z-10 flex-wrap">
                                @foreach($event->categories as $c)
                                    <span class="bg-[#b9eed7] text-[#002117] font-bold text-[11px] px-2.5 py-0.5 rounded-full shadow-xs">
                                        {{ $c->jarak }}K
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex flex-col p-6 flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#059669] uppercase tracking-wider">
                                    <span class="material-symbols-outlined text-[15px]">calendar_today</span>
                                    {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                                </span>
                            </div>

                            <h3 class="font-bold text-xl text-[#10241c] mb-2 line-clamp-2 group-hover:text-[#164a3a] transition-colors">
                                {{ $event->nama_event }}
                            </h3>

                            <div class="flex items-center gap-1.5 text-[#3f5249] text-xs mb-4 mt-auto">
                                <span class="material-symbols-outlined text-[16px] text-[#164a3a]">location_on</span>
                                <span class="line-clamp-1">{{ $event->lokasi }}</span>
                            </div>

                            <!-- Footer / Price -->
                            <div class="flex justify-between items-end pt-4 border-t border-[#cde0d5]/70 mt-auto">
                                <div class="flex flex-col">
                                    <span class="text-[11px] text-[#3f5249] font-semibold">Mulai dari</span>
                                    <span class="font-black text-lg text-[#003325]">
                                        Rp {{ number_format($event->categories->min('harga') ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                <a href="{{ route('events.show', $event) }}" class="bg-[#ebf5ef] text-[#164a3a] font-bold text-xs px-4 py-2.5 rounded-full group-hover:bg-[#164a3a] group-hover:text-white transition-colors shadow-xs inline-flex items-center gap-1">
                                    <span>Lihat Detail</span>
                                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-xl p-12 text-center shadow-sm border border-gray-100">
                        <p class="text-[#404944] font-semibold">Tidak ada event trail run yang ditemukan.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>

