<x-app-layout>
    <div class="flex flex-col w-full bg-[#f4f9f6]">
        <!-- Hero Section -->
        <section class="relative w-full min-h-[540px] sm:min-h-[640px] lg:min-h-[700px] flex items-center justify-center overflow-hidden bg-[#002117]">
            <div class="absolute inset-0 bg-cover bg-center z-0 scale-105 transform origin-center transition-transform duration-[10s] ease-out hover:scale-100" 
                 style="background-image: url('{{ asset('images/rinjani.jpg') }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#002117]/92 via-[#0d2b24]/70 to-[#0d2b24]/30 z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#002117]/85 via-transparent to-black/25 z-10"></div>
            
            <div class="relative z-20 w-full max-w-[1280px] px-5 sm:px-8 lg:px-12 py-14 sm:py-16 flex flex-col items-start gap-5 sm:gap-6">
                <div class="animate-fade-up inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-3.5 sm:px-4 py-1.5 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-[#10b981] animate-pulse"></span>
                    <span class="text-[10px] sm:text-xs font-bold text-[#b9eed7] uppercase tracking-widest">Indonesia Trail Running Platform</span>
                </div>

                <h1 class="animate-fade-up animate-delay-100 text-3xl sm:text-5xl lg:text-6xl font-black text-white max-w-2xl drop-shadow-lg tracking-tight leading-[1.1] [text-wrap:balance]">
                    FIND YOUR NEXT <span class="text-[#6ee7b7]">TRAIL</span>
                </h1>

                <p class="animate-fade-up animate-delay-200 text-sm sm:text-lg text-[#ebf5ef]/90 max-w-xl leading-relaxed drop-shadow-sm">
                    Temukan, daftar, dan ikuti event trail run terbaik di Nusantara dalam satu platform terpadu—lengkap dengan pembayaran resmi dan E-Ticket QR instan.
                </p>

                <div class="animate-fade-up animate-delay-300 flex flex-col sm:flex-row w-full sm:w-auto items-stretch sm:items-center gap-3 sm:gap-4 mt-1">
                    <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center gap-2 bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-7 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5 active:scale-[0.98]">
                        <span>Jelajahi Event</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="#galeri-trail" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white font-semibold text-sm px-7 py-3.5 rounded-full transition-all duration-300 backdrop-blur-md active:scale-[0.98]">
                        <span class="material-symbols-outlined text-[18px]">photo_library</span>
                        <span>Galeri Nusantara</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Trust & Platform Highlights Strip -->
        <section data-reveal class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-12 -mt-8 sm:-mt-10 relative z-30">
            <div class="bg-white rounded-2xl shadow-lg border border-[#cde0d5] grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#cde0d5]/70">
                <div class="p-4 sm:p-6 flex items-center gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-[#ebf5ef] text-[#164a3a] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px] sm:text-[24px]">verified_user</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#10241c]">Pembayaran Resmi Midtrans</h3>
                        <p class="text-xs text-[#3f5249] mt-0.5">Dukungan QRIS, Virtual Account, & E-Wallet otomatis.</p>
                    </div>
                </div>

                <div class="p-4 sm:p-6 flex items-center gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-[#d1fae5] text-[#065f46] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px] sm:text-[24px]">confirmation_number</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#10241c]">E-Ticket & Email Instan</h3>
                        <p class="text-xs text-[#3f5249] mt-0.5">Tiket resmi lengkap dengan kode BIB dan QR unik.</p>
                    </div>
                </div>

                <div class="p-4 sm:p-6 flex items-center gap-4">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-[#d8ede2] text-[#003325] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px] sm:text-[24px]">qr_code_scanner</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[#10241c]">Check-in Real-Time</h3>
                        <p class="text-xs text-[#3f5249] mt-0.5">Validasi peserta cepat via aplikasi mobile petugas.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Curated Experiences Section -->
        <section id="event-pilihan" class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-12 py-12 sm:py-16 flex flex-col gap-6 sm:gap-8">
            <div data-reveal class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-1 bg-[#059669] rounded-full"></div>
                        <span class="text-xs font-bold text-[#164a3a] uppercase tracking-widest">Curated Experiences</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight">Event Trail Run Pilihan</h2>
                </div>
                <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-[#164a3a] font-bold text-sm hover:text-[#059669] transition-colors group">
                    <span>Lihat Semua Event</span>
                    <span class="material-symbols-outlined text-[18px] transform group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                @forelse ($events as $event)
                    <article data-reveal data-reveal-delay="{{ ($loop->index % 3) * 100 }}" class="smooth-card group flex flex-col bg-white rounded-2xl shadow-sm hover:shadow-xl relative overflow-hidden border border-[#cde0d5]">
                        <div class="relative w-full aspect-video overflow-hidden bg-[#d8ede2]">
                            <img class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" 
                                 src="{{ $event->banner_url }}" 
                                 alt="{{ $event->nama_event }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20"></div>
                            
                            <!-- Favorite Toggle Button -->
                            @auth
                                @php
                                    $isFav = \App\Models\Favorite::where('user_id', auth()->id())->where('event_id', $event->id)->exists();
                                @endphp
                                <form action="{{ route('favorites.toggle', $event) }}" method="POST" class="absolute top-4 right-4 z-10">
                                    @csrf
                                    <button type="submit" class="w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow-md cursor-pointer hover:scale-110 transition-transform" title="{{ $isFav ? 'Hapus Favorit' : 'Tambah Favorit' }}">
                                        <span class="material-symbols-outlined text-[#ba1a1a] text-[18px]" style="font-variation-settings: 'FILL' {{ $isFav ? 1 : 0 }};">favorite</span>
                                    </button>
                                </form>
                            @endauth

                            <!-- Organizer Badge -->
                            <div class="absolute top-4 left-4 z-10">
                                <span class="bg-white/90 backdrop-blur-sm text-[#164a3a] font-bold text-[11px] px-3 py-1 rounded-full shadow-xs">
                                    {{ $event->organizer->nama_organizer ?? 'Official' }}
                                </span>
                            </div>

                            <!-- Category Distance Pills -->
                            <div class="absolute bottom-3 left-4 right-4 flex gap-1.5 z-10 flex-wrap">
                                @foreach($event->categories as $c)
                                    <span class="bg-[#b9eed7] text-[#002117] font-bold text-[11px] px-2.5 py-0.5 rounded-full shadow-xs">
                                        {{ $c->jarak }}K
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="p-6 flex flex-col gap-4 flex-grow justify-between">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2 text-[#059669] text-xs font-bold uppercase tracking-wider">
                                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                    <span>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</span>
                                </div>

                                <h3 class="font-bold text-xl text-[#10241c] line-clamp-2 group-hover:text-[#164a3a] transition-colors leading-snug">
                                    {{ $event->nama_event }}
                                </h3>

                                <div class="flex items-center gap-1.5 text-[#3f5249] text-xs">
                                    <span class="material-symbols-outlined text-[16px] text-[#164a3a]">location_on</span>
                                    <span class="line-clamp-1">{{ $event->lokasi }}</span>
                                </div>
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
                    <div class="col-span-full bg-white rounded-2xl p-12 text-center shadow-sm border border-[#cde0d5] flex flex-col items-center gap-3">
                        <span class="material-symbols-outlined text-[48px] text-[#164a3a]/40">landscape</span>
                        <p class="text-[#10241c] font-bold text-base">Belum ada event pilihan yang dipublikasikan saat ini.</p>
                        <p class="text-xs text-[#3f5249]">Silakan cek kembali nanti atau jelajahi katalog event kami.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- How It Works Section -->
        <section data-reveal class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-12 pb-12 sm:pb-16">
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-[#cde0d5] shadow-sm space-y-6 sm:space-y-8">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Alur Pendaftaran</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-[#10241c] mt-1">Mulai Lari dalam 3 Langkah</h2>
                    </div>
                    <a href="{{ route('events.index') }}" class="text-xs font-bold text-[#164a3a] bg-[#ebf5ef] hover:bg-[#d8ede2] px-4 py-2.5 rounded-full transition-colors">
                        Cari Event Sekarang
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                    <div data-reveal data-reveal-delay="0" class="smooth-card p-5 sm:p-6 rounded-2xl bg-[#f4f9f6] border border-[#cde0d5] space-y-3 hover:shadow-md">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#164a3a] text-white font-black text-sm">01</span>
                        <h3 class="font-bold text-base text-[#10241c]">Pilih Event & Kategori</h3>
                        <p class="text-xs text-[#3f5249] leading-relaxed">Temukan gunung impianmu, pilih kategori jarak (5K hingga 100K Ultra), dan isi data pelari serta kontak darurat.</p>
                    </div>
                    <div data-reveal data-reveal-delay="100" class="smooth-card p-5 sm:p-6 rounded-2xl bg-[#f4f9f6] border border-[#cde0d5] space-y-3 hover:shadow-md">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#059669] text-white font-black text-sm">02</span>
                        <h3 class="font-bold text-base text-[#10241c]">Bayar Aman via Midtrans</h3>
                        <p class="text-xs text-[#3f5249] leading-relaxed">Selesaikan pembayaran dalam batas waktu 1 jam menggunakan QRIS, Virtual Account Bank, atau E-Wallet favoritmu.</p>
                    </div>
                    <div data-reveal data-reveal-delay="200" class="smooth-card p-5 sm:p-6 rounded-2xl bg-[#f4f9f6] border border-[#cde0d5] space-y-3 hover:shadow-md">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-[#003325] text-white font-black text-sm">03</span>
                        <h3 class="font-bold text-base text-[#10241c]">Dapatkan E-Ticket QR</h3>
                        <p class="text-xs text-[#3f5249] leading-relaxed">E-Ticket resmi langsung terbit di dashboard dan dikirim ke emailmu untuk discan petugas saat hari perlombaan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dynamic Photo Showcase Section (Galeri Keindahan Trail Run) -->
        <section id="galeri-trail" class="w-full bg-[#ebf5ef] py-14 sm:py-20 border-t border-[#cde0d5]">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-12 flex flex-col gap-8 sm:gap-10">
                <div data-reveal class="flex flex-col items-center text-center gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-1 bg-[#059669] rounded-full"></div>
                        <span class="text-xs font-bold text-[#164a3a] uppercase tracking-widest">Trail Gallery</span>
                        <div class="w-8 h-1 bg-[#059669] rounded-full"></div>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-black text-[#10241c] tracking-tight">Keindahan Alam & Semangat Trail Run</h2>
                    <p class="text-sm sm:text-base text-[#3f5249] max-w-2xl">
                        Jelajahi pemandangan spektakuler gunung-gunung terbaik di Indonesia dan rasakan sensasi lari lintas alam yang tak terlupakan.
                    </p>
                </div>

                <!-- Grid Gallery Showcase -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <!-- Photo 1: Bromo Sunrise -->
                    <div data-reveal data-reveal-delay="0" class="smooth-card relative group rounded-2xl overflow-hidden shadow-md hover:shadow-xl aspect-[16/10] sm:aspect-[4/5] bg-[#002117]">
                        <img src="{{ asset('images/bromo.jpg') }}" alt="Gunung Bromo Trail Run" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#002117]/90 via-black/20 to-transparent opacity-85 group-hover:opacity-95 transition-opacity duration-300"></div>
                        <div class="absolute bottom-5 sm:bottom-6 left-5 sm:left-6 right-5 sm:right-6 text-white flex flex-col gap-1">
                            <span class="text-xs font-bold text-[#6ee7b7] tracking-wider uppercase">Jawa Timur</span>
                            <h3 class="font-black text-lg sm:text-xl leading-tight">Gunung Bromo</h3>
                            <p class="text-xs text-gray-200 line-clamp-2">Lautan pasir berbisik & matahari terbit memukau.</p>
                        </div>
                    </div>

                    <!-- Photo 2: Trail Runner Action -->
                    <div data-reveal data-reveal-delay="100" class="smooth-card relative group rounded-2xl overflow-hidden shadow-md hover:shadow-xl aspect-[16/10] sm:aspect-[4/5] bg-[#002117]">
                        <img src="{{ asset('images/event_catalogue_hero.jpg') }}" alt="Trail Runner Action" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#002117]/90 via-black/20 to-transparent opacity-85 group-hover:opacity-95 transition-opacity duration-300"></div>
                        <div class="absolute bottom-5 sm:bottom-6 left-5 sm:left-6 right-5 sm:right-6 text-white flex flex-col gap-1">
                            <span class="text-xs font-bold text-[#6ee7b7] tracking-wider uppercase">Pelari Lintas Alam</span>
                            <h3 class="font-black text-lg sm:text-xl leading-tight">Extreme Challenge</h3>
                            <p class="text-xs text-gray-200 line-clamp-2">Menguji ketahanan di rute berbatu dan bukit terjal.</p>
                        </div>
                    </div>

                    <!-- Photo 3: Danau Segara Anak Rinjani -->
                    <div data-reveal data-reveal-delay="200" class="smooth-card relative group rounded-2xl overflow-hidden shadow-md hover:shadow-xl aspect-[16/10] sm:aspect-[4/5] bg-[#002117]">
                        <img src="{{ asset('images/rinjani.jpg') }}" alt="Gunung Rinjani Lombok" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#002117]/90 via-black/20 to-transparent opacity-85 group-hover:opacity-95 transition-opacity duration-300"></div>
                        <div class="absolute bottom-5 sm:bottom-6 left-5 sm:left-6 right-5 sm:right-6 text-white flex flex-col gap-1">
                            <span class="text-xs font-bold text-[#6ee7b7] tracking-wider uppercase">Lombok, NTB</span>
                            <h3 class="font-black text-lg sm:text-xl leading-tight">Gunung Rinjani</h3>
                            <p class="text-xs text-gray-200 line-clamp-2">Danau Segara Anak & kawah megah Rinjani.</p>
                        </div>
                    </div>

                    <!-- Photo 4: Pegunungan Indonesia -->
                    <div data-reveal data-reveal-delay="300" class="smooth-card relative group rounded-2xl overflow-hidden shadow-md hover:shadow-xl aspect-[16/10] sm:aspect-[4/5] bg-[#002117]">
                        <img src="{{ asset('images/gunung1.jpg') }}" alt="Pegunungan Indonesia" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#002117]/90 via-black/20 to-transparent opacity-85 group-hover:opacity-95 transition-opacity duration-300"></div>
                        <div class="absolute bottom-5 sm:bottom-6 left-5 sm:left-6 right-5 sm:right-6 text-white flex flex-col gap-1">
                            <span class="text-xs font-bold text-[#6ee7b7] tracking-wider uppercase">Jawa Tengah</span>
                            <h3 class="font-black text-lg sm:text-xl leading-tight">Puncak Sindoro & Sumbing</h3>
                            <p class="text-xs text-gray-200 line-clamp-2">Pesona jajaran samudra awan di ketinggian.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Organizer Call-to-Action Section -->
        <section data-reveal class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 lg:px-12 py-12 sm:py-16">
            <div class="smooth-card relative rounded-3xl overflow-hidden bg-[#003325] text-white p-7 sm:p-12 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 sm:gap-8">
                <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('{{ asset('images/trail.jpg') }}')"></div>
                <div class="relative z-10 max-w-xl space-y-2">
                    <span class="text-xs font-bold text-[#6ee7b7] uppercase tracking-widest">Untuk Penyelenggara Event</span>
                    <h2 class="text-2xl sm:text-3xl font-black leading-tight">Kelola Event Trail Run Anda Secara Profesional</h2>
                    <p class="text-sm text-[#b9eed7]/90">
                        Atur kategori lomba, pantau pendaftar & ukuran jersey, integrasikan pembayaran otomatis, hingga validasi check-in di lapangan lewat aplikasi mobile petugas.
                    </p>
                </div>
                <div class="relative z-10 flex flex-wrap gap-3 shrink-0">
                    @auth
                        @if(auth()->user()->role === 'organizer')
                            <a href="{{ route('organizer.dashboard') }}" class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-6 py-3.5 rounded-full shadow-lg transition-all inline-flex items-center gap-2">
                                <span>Buka Dashboard Organizer</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                        @elseif(auth()->user()->role === 'user')
                            <a href="{{ route('organizer.register-form') }}" class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-6 py-3.5 rounded-full shadow-lg transition-all inline-flex items-center gap-2">
                                <span>Daftar Jadi Organizer</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-6 py-3.5 rounded-full shadow-lg transition-all inline-flex items-center gap-2">
                            <span>Mulai Sekarang</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    @endauth
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
