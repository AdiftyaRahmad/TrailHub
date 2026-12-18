<x-app-layout>
    <div class="flex flex-col w-full min-h-screen bg-[#f4f9f6] text-[#10241c]">
        <div class="w-full max-w-[1280px] mx-auto px-6 sm:px-12 py-8">
            
            <!-- Breadcrumbs matching Stitch Screen 4 -->
            <nav class="flex items-center gap-2 text-xs font-semibold text-gray-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-[#164a3a] transition-colors">Beranda</a>
                <span class="material-symbols-outlined text-[16px] text-gray-400">chevron_right</span>
                <span class="text-[#164a3a] font-bold">Profil Saya</span>
            </nav>

            <!-- Notification Feedback Banner -->
            @if (session('status') === 'profile-updated')
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-[#164a3a] text-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span class="font-bold">Profil Anda berhasil diperbarui!</span>
                    </div>
                </div>
            @endif

            <!-- Streamlined Minimalist Header (Stitch Screen 4) -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-xs mb-8 border border-gray-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="relative w-20 h-20 rounded-full ring-4 ring-[#dae5e0] overflow-hidden bg-[#164a3a] text-white flex-shrink-0 flex items-center justify-center font-black text-2xl shadow-sm">
                        @if($user->avatar ?? false)
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        @endif
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h1 class="text-2xl sm:text-3xl font-black text-[#151c27] tracking-tight">{{ $user->name }}</h1>
                            <span class="px-3 py-0.5 rounded-full bg-[#b9eed7] text-[#1c4f3f] text-xs font-bold flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">verified</span> Terverifikasi
                            </span>
                            <span class="px-3 py-0.5 rounded-full bg-[#ebf5ef] text-[#164a3a] text-xs font-bold uppercase tracking-wider">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-600 mt-1 flex items-center gap-1.5 font-medium">
                            <span class="material-symbols-outlined text-[18px] text-[#164a3a]">mail</span> 
                            {{ $user->email }}
                        </p>
                    </div>
                </div>

                <!-- Essential Quick Stats & Edit Action -->
                <div class="flex items-center justify-between md:justify-end gap-6 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-gray-100">
                    <div class="flex items-center gap-6">
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Event Selesai</p>
                            <p class="text-2xl sm:text-3xl font-black text-[#164a3a] leading-tight">{{ $eventSelesaiCount }}</p>
                        </div>
                        <div class="w-px h-8 bg-gray-200"></div>
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Jarak</p>
                            <p class="text-2xl sm:text-3xl font-black text-[#164a3a] leading-tight">{{ $totalJarak }} <span class="text-xs font-semibold text-gray-500">km</span></p>
                        </div>
                    </div>
                    <a href="#modal-edit-profile" onclick="document.getElementById('modal-edit-profile').classList.remove('hidden')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#164a3a] hover:bg-[#003325] text-white transition-all text-xs font-bold shadow-md hover:shadow-lg transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        <span>Edit Profil</span>
                    </a>
                </div>
            </div>

            <!-- 2-Column Simplified Body -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Column: Data Pribadi & Riwayat Registrasi (8 Cols) -->
                <div class="lg:col-span-8 flex flex-col gap-8">
                    
                    <!-- Section: Informasi Pribadi & Kontak -->
                    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-xs border border-gray-100">
                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                            <div>
                                <h2 class="text-xl font-black text-[#151c27]">Informasi Pribadi</h2>
                                <p class="text-xs text-gray-500 font-medium">Data identitas resmi akun TRAILHUB Anda.</p>
                            </div>
                            <button onclick="document.getElementById('modal-edit-profile').classList.remove('hidden')" class="text-[#164a3a] font-bold text-xs flex items-center gap-1.5 hover:underline cursor-pointer">
                                <span class="material-symbols-outlined text-[16px]">edit_square</span>
                                <span>Ubah Data</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="p-4 rounded-xl bg-[#ebf5ef] border border-[#cde0d5]">
                                <span class="text-[10px] font-extrabold text-[#3f5249] uppercase tracking-wider block mb-1">Nama Lengkap</span>
                                <p class="text-sm font-black text-[#10241c]">{{ $user->name }}</p>
                            </div>
                            <div class="p-4 rounded-xl bg-[#ebf5ef] border border-[#cde0d5]">
                                <span class="text-[10px] font-extrabold text-[#3f5249] uppercase tracking-wider block mb-1">Alamat Email</span>
                                <p class="text-sm font-black text-[#10241c] truncate">{{ $user->email }}</p>
                            </div>
                            <div class="p-4 rounded-xl bg-[#ebf5ef] border border-[#cde0d5]">
                                <span class="text-[10px] font-extrabold text-[#3f5249] uppercase tracking-wider block mb-1">No. WhatsApp</span>
                                <p class="text-sm font-black text-[#10241c]">{{ $user->no_hp ?? '- Belum diisi -' }}</p>
                            </div>
                        </div>
                    </div>



                    <!-- Section: Riwayat Registrasi Terbaru (Integrated Feature) -->
                    <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-xs border border-gray-100">
                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-gray-100">
                            <div>
                                <h2 class="text-xl font-black text-[#151c27]">Riwayat Registrasi Event Saya</h2>
                                <p class="text-xs text-gray-500 font-medium">Daftar perlombaan yang diikuti & status tiket.</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="text-[#164a3a] font-bold text-xs hover:underline">Lihat Semua</a>
                        </div>

                        <div class="space-y-4">
                            @forelse($registrations->take(3) as $reg)
                                <div class="p-4 rounded-xl border border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 hover:border-[#164a3a] transition-all">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-[#ebf5ef] text-[#164a3a] flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-[24px]">directions_run</span>
                                        </div>
                                        <div class="flex flex-col">
                                            <h3 class="font-bold text-sm text-[#151c27]">{{ $reg->eventCategory->event->nama_event ?? 'Event Trail' }}</h3>
                                            <p class="text-xs text-gray-500">
                                                Kategori {{ $reg->eventCategory->nama_kategori ?? '' }} ({{ $reg->eventCategory->jarak ?? 0 }}K) • {{ \Carbon\Carbon::parse($reg->tanggal_daftar)->format('d M Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $reg->status === 'paid' || $reg->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($reg->status === 'expired' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-[#d1fae5] text-[#065f46] border-[#6ee7b7]') }}">
                                            {{ strtoupper($reg->status === 'paid' || $reg->status === 'confirmed' ? 'LUNAS' : $reg->status) }}
                                        </span>
                                        @if(($reg->status === 'paid' || $reg->status === 'confirmed') && $reg->ticket)
                                            <a href="{{ route('tickets.show', $reg->kode_pendaftaran) }}" class="bg-[#164a3a] text-white text-xs font-bold px-4 py-2 rounded-full hover:bg-[#003325] transition-colors">
                                                E-Ticket
                                            </a>
                                        @elseif($reg->status === 'pending')
                                            <a href="{{ route('checkout.show', $reg->kode_pendaftaran) }}" class="bg-[#059669] text-white text-xs font-bold px-4 py-2 rounded-full hover:bg-[#047857] transition-colors">
                                                Bayar
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center bg-gray-50 rounded-xl text-xs text-gray-500">
                                    Belum ada registrasi event. <a href="{{ route('events.index') }}" class="text-[#164a3a] font-bold underline">Jelajahi Event Now</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Right Column: Race Terdekat & Pengaturan Ringkas (4 Cols - Stitch Screen 4) -->
                <div class="lg:col-span-4 flex flex-col gap-6">
                    
                    <!-- Clean Upcoming Event Card (Stitch Screen 4) -->
                    <div class="bg-white rounded-2xl p-6 shadow-xs border border-gray-100 flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Race Yang Akan Datang</span>
                            @if($upcomingRegistration)
                                @if($upcomingRegistration->status === 'paid' || $upcomingRegistration->status === 'confirmed')
                                    <span class="px-3 py-0.5 rounded-full bg-[#b9eed7] text-[#1c4f3f] text-xs font-bold">Terkonfirmasi</span>
                                @else
                                    <span class="px-3 py-0.5 rounded-full bg-[#d1fae5] text-[#065f46] text-xs font-bold">Pending Pembayaran</span>
                                @endif
                            @else
                                <span class="px-3 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">Tidak ada race</span>
                            @endif
                        </div>

                        @if($upcomingRegistration)
                            <div>
                                <h3 class="text-xl font-black text-[#151c27] mb-1 leading-snug">
                                    {{ $upcomingRegistration->eventCategory->event->nama_event ?? 'Event Trail Run' }}
                                </h3>
                                <p class="text-xs text-gray-600 flex items-center gap-1.5 font-medium mt-1">
                                    <span class="material-symbols-outlined text-[16px] text-[#164a3a]">event</span> 
                                    {{ \Carbon\Carbon::parse(optional($upcomingRegistration->eventCategory->event)->tanggal_mulai)->format('d M Y') }} • {{ optional($upcomingRegistration->eventCategory)->nama_kategori }} ({{ optional($upcomingRegistration->eventCategory)->jarak }}K)
                                </p>
                            </div>

                            @if(($upcomingRegistration->status === 'paid' || $upcomingRegistration->status === 'confirmed') && $upcomingRegistration->ticket)
                                <a href="{{ route('tickets.show', $upcomingRegistration->kode_pendaftaran) }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#164a3a] hover:bg-[#003325] text-white transition-all text-xs font-bold shadow-md hover:shadow-lg">
                                    <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                                    <span>Lihat E-Ticket</span>
                                </a>
                            @elseif($upcomingRegistration->status === 'pending')
                                <a href="{{ route('checkout.show', $upcomingRegistration->kode_pendaftaran) }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#059669] hover:bg-[#047857] text-white transition-all text-xs font-bold shadow-md hover:shadow-lg">
                                    <span class="material-symbols-outlined text-[18px]">payments</span>
                                    <span>Selesaikan Pembayaran</span>
                                </a>
                            @endif
                        @else
                            <div class="py-4 text-center text-xs text-gray-500">
                                Anda tidak memiliki agenda race yang akan datang.
                            </div>
                            <a href="{{ route('events.index') }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#059669] text-white text-xs font-bold shadow-md hover:bg-[#047857] transition-all">
                                <span class="material-symbols-outlined text-[18px]">search</span>
                                <span>Cari Event Sekarang</span>
                            </a>
                        @endif
                    </div>

                    <!-- Concise Account Links (Stitch Screen 4) -->
                    <div class="bg-white rounded-2xl p-6 shadow-xs border border-gray-100 flex flex-col gap-2">
                        <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pengaturan Akun</h4>
                        
                        <button onclick="document.getElementById('modal-update-password').classList.remove('hidden')" class="flex items-center justify-between p-3 rounded-xl hover:bg-[#f0f3ff] transition-colors text-[#151c27] text-xs font-semibold w-full text-left">
                            <span class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[20px] text-[#164a3a]">lock</span> 
                                Ubah Kata Sandi
                            </span>
                            <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                        </button>

                        <a href="{{ route('favorites.index') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-[#f0f3ff] transition-colors text-[#151c27] text-xs font-semibold w-full">
                            <span class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[20px] text-[#ba1a1a]">favorite</span> 
                                Event Favorit Saya
                            </span>
                            <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                        </a>

                        <a href="{{ route('notifications.index') }}" class="flex items-center justify-between p-3 rounded-xl hover:bg-[#f0f3ff] transition-colors text-[#151c27] text-xs font-semibold w-full">
                            <span class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[20px] text-[#164a3a]">notifications</span> 
                                Notifikasi Akun
                            </span>
                            <span class="material-symbols-outlined text-gray-400 text-[18px]">chevron_right</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-gray-100">
                            @csrf
                            <button type="submit" class="flex items-center justify-between p-3 rounded-xl hover:bg-red-50 text-red-600 transition-colors text-xs font-bold w-full text-left">
                                <span class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-[20px]">logout</span> 
                                    Keluar (Logout)
                                </span>
                                <span class="material-symbols-outlined text-red-400 text-[18px]">chevron_right</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Modal 1: Edit Profile (Nama, Email, No HP & Foto Profil) -->
    <div id="modal-edit-profile" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-6">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-black text-lg text-[#151c27]">Edit Profil Saya</h3>
                <button onclick="document.getElementById('modal-edit-profile').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('patch')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Foto Profil</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full bg-[#f9f9ff] text-xs px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#164a3a] file:text-white hover:file:bg-[#003325]">
                    <span class="text-[10px] text-gray-400 mt-1 block">Format: JPG, PNG, WEBP. Maksimal 2MB.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-[#f9f9ff] text-xs px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none font-medium">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-[#f9f9ff] text-xs px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none font-medium">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">No. WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 08123456789" class="w-full bg-[#f9f9ff] text-xs px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none font-medium">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modal-edit-profile').classList.add('hidden')" class="px-5 py-2.5 rounded-full border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#164a3a] text-white text-xs font-bold shadow-md hover:bg-[#003325]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Ubah Password -->
    <div id="modal-update-password" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-6">
            <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                <h3 class="font-black text-lg text-[#151c27]">Ubah Kata Sandi</h3>
                <button onclick="document.getElementById('modal-update-password').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full bg-[#f9f9ff] text-xs px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" required class="w-full bg-[#f9f9ff] text-xs px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-[#f9f9ff] text-xs px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#164a3a] focus:outline-none">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modal-update-password').classList.add('hidden')" class="px-5 py-2.5 rounded-full border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-[#164a3a] text-white text-xs font-bold shadow-md hover:bg-[#003325]">
                        Simpan Sandi Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
