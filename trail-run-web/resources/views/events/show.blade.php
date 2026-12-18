<x-app-layout>
    <div class="flex flex-col w-full relative pb-28 md:pb-16">
        <!-- Hero Section from Stitch 03-event-detail -->
        <div class="w-full relative h-[380px] sm:h-[480px] -mt-16 sm:-mt-20 flex flex-col justify-end overflow-hidden bg-[#0d2b24]">
            <div class="absolute inset-0 w-full h-full bg-cover bg-center" 
                 style="background-image: url('{{ $event->banner_url }}')"></div>

            <!-- Gradient Overlay for readability -->
            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/80 to-black/30"></div>
            
            <div class="relative z-10 w-full max-w-[1280px] mx-auto px-6 sm:px-12 pb-8 grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-8 flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="bg-[#164a3a] text-white font-bold text-xs px-3.5 py-1.5 rounded-full uppercase tracking-wider shadow-sm">
                            {{ $event->organizer->nama_organizer ?? 'Official Series' }}
                        </span>
                        <span class="bg-emerald-100 text-[#164a3a] font-bold text-xs px-3.5 py-1.5 rounded-full flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">verified</span> Verified Event
                        </span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-black text-[#151c27] max-w-[800px] leading-tight tracking-tight">
                        {{ $event->nama_event }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-6 mt-1">
                        <div class="flex items-center gap-2 bg-white/80 backdrop-blur-md px-3.5 py-2 rounded-xl border border-gray-200/80 shadow-xs">
                            <span class="material-symbols-outlined text-[#164a3a] text-[20px]">calendar_month</span>
                            <div class="flex flex-col">
                                <span class="font-bold text-[10px] uppercase text-gray-500 leading-none">Tanggal</span>
                                <span class="text-xs font-bold text-[#151c27]">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 bg-white/80 backdrop-blur-md px-3.5 py-2 rounded-xl border border-gray-200/80 shadow-xs">
                            <span class="material-symbols-outlined text-[#164a3a] text-[20px]">location_on</span>
                            <div class="flex flex-col">
                                <span class="font-bold text-[10px] uppercase text-gray-500 leading-none">Lokasi</span>
                                <span class="text-xs font-bold text-[#151c27]">{{ $event->lokasi }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 bg-white/80 backdrop-blur-md px-3.5 py-2 rounded-xl border border-gray-200/80 shadow-xs">
                            <span class="material-symbols-outlined text-[#164a3a] text-[20px]">groups</span>
                            <div class="flex flex-col">
                                <span class="font-bold text-[10px] uppercase text-gray-500 leading-none">Penyelenggara</span>
                                <span class="text-xs font-bold text-[#151c27]">{{ $event->organizer->nama_organizer ?? 'TrailHub Official' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hidden md:flex md:col-span-4 items-end justify-end flex-col gap-3">
                    @auth
                        @php
                            $isFav = \App\Models\Favorite::where('user_id', auth()->id())->where('event_id', $event->id)->exists();
                        @endphp
                        <form action="{{ route('favorites.toggle', $event) }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 bg-white text-[#ba1a1a] border border-gray-200 px-5 py-2.5 rounded-full font-bold text-xs shadow-md hover:bg-red-50 hover:scale-105 transition-all cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' {{ $isFav ? 1 : 0 }};">favorite</span>
                                <span>{{ $isFav ? 'Favorit Saya' : 'Tambah ke Favorit' }}</span>
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>

        @php
            $activeCat = $event->categories->first();
        @endphp

        <!-- Main Content & Sidebar -->
        <div class="w-full max-w-[1280px] mx-auto px-6 sm:px-12 grid grid-cols-1 md:grid-cols-12 gap-8 -mt-8 relative z-20">
            <!-- Main Left Column: Informasi Lengkap Event -->
            <div class="md:col-span-8 flex flex-col gap-10 pt-6">
                
                <!-- Section 01: Deskripsi & Tentang Event -->
                <section class="flex flex-col gap-6 relative">
                    <div class="absolute -left-12 top-0 h-full w-1 bg-gradient-to-b from-[#164a3a] via-[#164a3a]/20 to-transparent hidden md:block"></div>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#151c27] flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-[#dae5e0] text-[#141d1b] flex items-center justify-center font-bold text-xs">01</span>
                        Tentang Event & Informasi Jalur
                    </h2>
                    <div class="prose max-w-none text-[#404944] leading-relaxed text-base whitespace-pre-line bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100">
                        {{ $event->deskripsi }}
                    </div>

                    <!-- Feature Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-2">
                        <div class="bg-[#ebf5ef] rounded-xl p-5 flex flex-col gap-2 shadow-xs transition-transform hover:-translate-y-1 border border-[#cde0d5]">
                            <span class="material-symbols-outlined text-[#164a3a] text-[28px]">altitude</span>
                            <span class="font-semibold text-xs text-[#10241c]">Max Elevation Gain</span>
                            <span class="text-2xl font-black text-[#164a3a]" id="active-elevation-gain">{{ $activeCat->elevation_gain ?? '-' }}</span>
                        </div>
                        <div class="bg-[#ebf5ef] rounded-xl p-5 flex flex-col gap-2 shadow-xs transition-transform hover:-translate-y-1 border border-[#cde0d5]">
                            <span class="material-symbols-outlined text-[#164a3a] text-[28px]">terrain</span>
                            <span class="font-semibold text-xs text-[#10241c]">Terrain Type</span>
                            <span class="text-2xl font-black text-[#164a3a]">Mountain Trail</span>
                        </div>
                        <div class="bg-[#ebf5ef] rounded-xl p-5 flex flex-col gap-2 shadow-xs transition-transform hover:-translate-y-1 border border-[#cde0d5]">
                            <span class="material-symbols-outlined text-[#164a3a] text-[28px]">schedule</span>
                            <span class="font-semibold text-xs text-[#10241c]">Start Time</span>
                            <span class="text-2xl font-black text-[#164a3a]" id="active-start-time">{{ $activeCat->start_time ?? '06:00' }} WIB</span>
                        </div>
                    </div>

                    <!-- SVG Elevation Sparkline Profile Graph -->
                    <div class="mt-4 bg-[#ebf5ef] rounded-2xl p-6 flex flex-col gap-4 shadow-sm border border-[#cde0d5]">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-sm text-[#151c27]">Elevation Profile Route Graph</h3>
                                <p class="text-xs text-[#404944]">Profil ketinggian rute perlombaan trail run</p>
                            </div>
                            <span class="text-[11px] font-bold text-[#164a3a] bg-white px-3 py-1 rounded-full border border-gray-200 shadow-xs">Official Map</span>
                        </div>
                        <div class="h-[140px] w-full text-[#164a3a] opacity-80 pt-2">
                            <svg class="w-full h-full overflow-visible" preserveAspectRatio="none" style="fill:none;stroke:currentColor;stroke-width:3.5;stroke-linejoin:round;" viewBox="0 0 1000 200">
                                <path d="M0,180 L100,160 L200,80 L250,50 L300,90 L400,170 L500,160 L600,140 L700,60 L750,30 L800,100 L900,170 L1000,180"></path>
                                <path d="M0,180 L100,160 L200,80 L250,50 L300,90 L400,170 L500,160 L600,140 L700,60 L750,30 L800,100 L900,170 L1000,180 L1000,200 L0,200 Z" style="fill:currentColor;stroke:none;opacity:0.12;"></path>
                            </svg>
                        </div>
                    </div>
                </section>

                <!-- Section 02: Kategori Lomba & Fasilitas Peserta -->
                <section class="flex flex-col gap-6 relative mt-4">
                    <div class="absolute -left-12 top-0 h-full w-1 bg-gradient-to-b from-transparent via-[#6ee7b7]/50 to-transparent hidden md:block"></div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl sm:text-3xl font-black text-[#151c27] flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-[#dae5e0] text-[#141d1b] flex items-center justify-center font-bold text-xs">02</span>
                            Kategori Lomba & Fasilitas Peserta
                        </h2>
                        <span class="text-xs text-[#164a3a] font-semibold bg-[#ebf5ef] border border-[#cde0d5] px-3 py-1 rounded-full">Pilih salah satu kategori</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($event->categories as $index => $cat)
                            <label class="group relative cursor-pointer block">
                                <input class="peer sr-only category-select-radio" name="selected_category" type="radio" value="{{ $cat->id }}"
                                       data-name="{{ $cat->nama_kategori }} ({{ $cat->jarak }}K)"
                                       data-price="Rp {{ number_format($cat->harga, 0, ',', '.') }}"
                                       data-elevation="{{ $cat->elevation_gain ?? '-' }}"
                                       data-starttime="{{ ($cat->start_time ?? '06:00') . ' WIB' }}"
                                       {{ $index === 0 ? 'checked' : '' }} />
                                <div class="bg-white rounded-2xl p-6 shadow-sm border-2 border-[#cde0d5] peer-checked:border-[#164a3a] peer-checked:bg-[#ebf5ef]/60 hover:shadow-md transition-all flex flex-col justify-between h-full">
                                    <div>
                                        <div class="flex justify-between items-start mb-4">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-3xl font-black text-[#10241c] group-hover:text-[#164a3a] transition-colors">{{ $cat->nama_kategori }}</span>
                                                <span class="text-xs font-bold text-[#164a3a] bg-[#d8ede2] px-3 py-1 rounded-full w-max">{{ $cat->jarak }} KM Distance</span>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2 text-xs text-[#3f5249]">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-[18px] text-[#164a3a]">group</span>
                                                <span>Kuota Tersedia: <strong class="text-[#10241c] font-bold">{{ $cat->kuota_tersedia }} Slot</strong></span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-[18px] text-[#164a3a]">timer</span>
                                                <span>Cut-Off Time (COT): <strong class="text-[#10241c] font-bold">{{ $cat->cut_off_time ?? '3 Hours' }}</strong></span>
                                            </div>
                                            <div class="flex items-start gap-2">
                                                <span class="material-symbols-outlined text-[18px] text-[#164a3a] shrink-0">check_circle</span>
                                                <span>{{ $cat->race_inclusions ?? 'Jersey, BIB Timing Chip, Finisher Medal' }}</span>
                                            </div>
                                            @if($cat->qualifications)
                                                <div class="flex items-start gap-2 pt-1 text-[#164a3a]">
                                                    <span class="material-symbols-outlined text-[18px] shrink-0">verified</span>
                                                    <span><strong>Kualifikasi:</strong> {{ $cat->qualifications }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mt-6 pt-4 border-t border-[#cde0d5]/60">
                                        <span class="text-[11px] font-bold uppercase text-[#3f5249] block">Biaya Registrasi</span>
                                        <span class="text-2xl font-black text-[#164a3a]">Rp {{ number_format($cat->harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <!-- Section 03: Aturan & Mandatory Gear -->
                <section class="flex flex-col gap-6 relative mt-4">
                    <h2 class="text-2xl sm:text-3xl font-black text-[#10241c] flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-[#d8ede2] text-[#164a3a] flex items-center justify-center font-bold text-xs">03</span>
                        Perlengkapan Wajib (Mandatory Gear)
                    </h2>
                    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-[#cde0d5] space-y-4 text-xs sm:text-sm text-[#3f5249]">
                        <div class="flex items-start gap-3 p-3 bg-[#ebf5ef] rounded-xl border border-[#cde0d5]">
                            <span class="material-symbols-outlined text-[#164a3a] shrink-0 text-[22px]">medical_services</span>
                            <div>
                                <span class="font-bold text-[#10241c]">Sistem Hidrasi Mandatori:</span> Minimum 1.0 Liter botol/soft flask wajib dibawa pelari selama di lintasan.
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-[#ebf5ef] rounded-xl border border-[#cde0d5]">
                            <span class="material-symbols-outlined text-[#164a3a] shrink-0 text-[22px]">emergency</span>
                            <div>
                                <span class="font-bold text-[#151c27]">Peralatan Keselamatan:</span> Peluit darurat, survival blanket (alumunium foil), dan ponsel aktif terisi daya penuh.
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Sidebar / Sticky Booking Panel connected to selected category -->
            <div class="md:col-span-4 relative mt-6 md:mt-0">
                <div class="sticky top-[100px] bg-white rounded-2xl shadow-xl border border-gray-200 p-6 flex flex-col gap-6 z-30">
                    <div class="flex flex-col gap-2 pb-4 border-b border-gray-200">
                        <span class="font-bold text-xs text-[#404944] uppercase tracking-wider">Registration Status</span>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-[#164a3a] animate-pulse"></div>
                            <span class="font-black text-base text-[#164a3a]">Open for Registration</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Pendaftaran dibuka hingga kuota terpenuhi.</p>
                    </div>

                    <div class="flex flex-col gap-2 py-2">
                        <span class="font-bold text-xs text-[#404944]">Kategori Terpilih</span>
                        <div class="flex items-center justify-between text-[#151c27] min-h-[32px]">
                            <span class="text-sm font-extrabold text-[#164a3a]" id="summary-category">{{ $activeCat->nama_kategori ?? 'Pilih Kategori' }} ({{ $activeCat->jarak ?? 0 }}K)</span>
                            <span class="text-xl font-black text-[#003325]" id="summary-price">Rp {{ number_format($activeCat->harga ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 mt-2">
                        <a href="{{ route('events.register', ['event' => $event->id, 'category_id' => $activeCat->id ?? '']) }}" id="btn-daftar-sekarang" class="w-full bg-[#059669] hover:bg-[#047857] text-white font-black text-sm px-6 py-4 rounded-full shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all text-center flex justify-center items-center gap-2 uppercase tracking-wider">
                            <span>Daftar Event Sekarang</span>
                            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                        </a>
                        <p class="text-xs text-gray-500 text-center flex items-center justify-center gap-1 mt-1">
                            <span class="material-symbols-outlined text-[14px] text-[#164a3a]">lock</span>
                            <span>Enkripsi Aman 256-bit via TrailHub</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sticky Bottom Booking Bar -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#dae5e0] px-4 py-3 shadow-[0_-8px_30px_rgba(0,0,0,0.08)]">
        <div class="flex items-center justify-between gap-3 max-w-lg mx-auto">
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-[#404944] block truncate" id="summary-category-mobile">{{ $activeCat->nama_kategori ?? 'Pilih Kategori' }} ({{ $activeCat->jarak ?? 0 }}K)</span>
                <span class="text-base font-black text-[#003325] block" id="summary-price-mobile">Rp {{ number_format($activeCat->harga ?? 0, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('events.register', ['event' => $event->id, 'category_id' => $activeCat->id ?? '']) }}" id="btn-daftar-mobile" class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-xs px-5 py-3 rounded-full shadow-md active:scale-95 transition-all inline-flex items-center gap-1.5 shrink-0">
                <span>Daftar Sekarang</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const categoryRadios = document.querySelectorAll('.category-select-radio');
            const summaryCategory = document.getElementById('summary-category');
            const summaryPrice = document.getElementById('summary-price');
            const btnDaftar = document.getElementById('btn-daftar-sekarang');
            const summaryCategoryMobile = document.getElementById('summary-category-mobile');
            const summaryPriceMobile = document.getElementById('summary-price-mobile');
            const btnDaftarMobile = document.getElementById('btn-daftar-mobile');
            const activeElevationGain = document.getElementById('active-elevation-gain');
            const activeStartTime = document.getElementById('active-start-time');

            categoryRadios.forEach(radio => {
                radio.addEventListener('change', (e) => {
                    const catId = e.target.value;
                    const name = e.target.getAttribute('data-name');
                    const price = e.target.getAttribute('data-price');
                    const elevation = e.target.getAttribute('data-elevation');
                    const startTime = e.target.getAttribute('data-starttime');
                    const targetUrl = `{{ route('events.register', $event) }}?category_id=${catId}`;

                    if (summaryCategory) summaryCategory.textContent = name;
                    if (summaryPrice) summaryPrice.textContent = price;
                    if (btnDaftar) btnDaftar.href = targetUrl;

                    if (summaryCategoryMobile) summaryCategoryMobile.textContent = name;
                    if (summaryPriceMobile) summaryPriceMobile.textContent = price;
                    if (btnDaftarMobile) btnDaftarMobile.href = targetUrl;

                    if (activeElevationGain && elevation) activeElevationGain.textContent = elevation;
                    if (activeStartTime && startTime) activeStartTime.textContent = startTime;
                });
            });
        });
    </script>
</x-app-layout>
