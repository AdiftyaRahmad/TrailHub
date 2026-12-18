<x-organizer-layout>
    <!-- Top Header & Breadcrumb -->
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-5 sm:p-6 rounded-2xl shadow-xs border border-[#cde0d5]">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#059669]">Organizer Dashboard</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] mt-1 tracking-tight">Buat Event Trail Run Baru</h1>
        </div>
        <a href="{{ route('organizer.events.index') }}" class="inline-flex items-center gap-2 bg-[#ebf5ef] text-[#164a3a] hover:bg-[#d8ede2] px-4 py-2 rounded-full text-xs font-bold transition-all">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Batal & Kembali</span>
        </a>
    </div>

    <!-- Error Alerts -->
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 p-5 rounded-2xl shadow-xs space-y-2">
            <div class="flex items-center gap-2 font-bold text-sm">
                <span class="material-symbols-outlined text-red-600 text-[20px]">warning</span>
                <span>Terdapat kesalahan pada isian form:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Form Card -->
    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-10 shadow-sm border border-[#cde0d5] relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

        <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Section 1: Informasi Utama Event -->
            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-[#cde0d5]">
                    <div class="w-10 h-10 rounded-xl bg-[#ebf5ef] text-[#164a3a] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[22px]">event_note</span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#10241c]">Informasi Utama Event</h3>
                        <p class="text-xs text-[#3f5249]">Isi data dasar seputar event lari lintas alam yang akan Anda selenggarakan.</p>
                    </div>
                </div>

                <!-- Nama Event -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Nama Event Trail Run</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">directions_run</span>
                        <input type="text" name="nama_event" value="{{ old('nama_event') }}" placeholder="Contoh: Merbabu Trail Run 2026" 
                               class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                    </div>
                </div>

                <!-- Lokasi Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Lokasi (Kota / Provinsi)</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">location_on</span>
                            <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Jawa Tengah" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Alamat Lengkap Venue / Race Pack</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">map</span>
                            <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Basecamp Selo, Boyolali" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                </div>

                <!-- Tanggal & Waktu Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Tanggal & Waktu Mulai</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">event</span>
                            <input type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Tanggal & Waktu Selesai</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">event_available</span>
                            <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Deskripsi Lengkap Event</label>
                    <textarea name="deskripsi" rows="4" placeholder="Jelaskan rute lari, keindahan alam, rincian tempat transit, dll..." 
                              class="w-full p-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>{{ old('deskripsi') }}</textarea>
                </div>

                <!-- Banner Upload -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Banner / Poster Event (Gambar)</label>
                    <div class="p-6 bg-[#f4f9f6] border-2 border-dashed border-[#b8d1c4] rounded-xl text-center hover:border-[#164a3a] transition-all">
                        <span class="material-symbols-outlined text-[36px] text-[#164a3a] mb-2">add_photo_alternate</span>
                        <p class="text-xs text-[#3f5249] font-medium mb-3">Upload banner horizontal (JPG, PNG, WEBP - Max 5MB)</p>
                        <input type="file" name="banner" accept="image/*" class="text-xs text-[#3f5249] file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#164a3a] file:text-white hover:file:bg-[#003325] cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Section 2: Kategori Lomba -->
            <div class="space-y-6 pt-6 border-t border-[#cde0d5]">
                <div class="flex flex-wrap justify-between items-center gap-3 pb-3 border-b border-[#cde0d5]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#d8ede2] text-[#164a3a] flex items-center justify-center font-bold">
                            <span class="material-symbols-outlined text-[22px]">format_list_bulleted</span>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-base text-[#10241c]">Kategori Lomba & Kuota Tiket</h3>
                            <p class="text-xs text-[#3f5249]">Tentukan kategori jarak, harga tiket, dan kuota yang tersedia.</p>
                        </div>
                    </div>
                    <button type="button" onclick="addCategoryRow()" class="inline-flex items-center gap-1.5 bg-[#164a3a] hover:bg-[#003325] text-white text-xs font-bold px-4 py-2 rounded-full shadow-xs transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">add</span>
                        <span>Tambah Kategori</span>
                    </button>
                </div>

                <div id="categories-container" class="space-y-4">
                    <!-- Default Category Row 0 -->
                    <div class="category-row bg-[#f4f9f6] p-5 rounded-2xl border border-[#cde0d5] relative space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-extrabold uppercase text-[#164a3a] tracking-wider">Kategori #1</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Nama Kategori</label>
                                <input type="text" name="kategori[0][nama_kategori]" value="10K" placeholder="misal: 10K" 
                                       class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Jarak (KM)</label>
                                <input type="text" name="kategori[0][jarak]" value="10" placeholder="10" 
                                       class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Harga Tiket (Rp)</label>
                                <input type="number" name="kategori[0][harga]" value="350000" placeholder="350000" 
                                       class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Kuota Peserta</label>
                                <input type="number" name="kategori[0][kuota]" value="200" placeholder="200" 
                                       class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-[#cde0d5]">
                <button type="submit" class="w-full h-[54px] bg-[#059669] hover:bg-[#047857] text-white font-extrabold text-sm rounded-xl uppercase tracking-widest shadow-lg hover:shadow-xl hover:-translate-y-[1px] active:translate-y-0 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                    <span>Simpan & Ajukan Event Ke Admin</span>
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        let categoryCount = 1;

        function addCategoryRow() {
            const container = document.getElementById('categories-container');
            const newRow = document.createElement('div');
            newRow.className = 'category-row bg-[#f4f9f6] p-5 rounded-2xl border border-[#cde0d5] relative space-y-4 mt-4';
            newRow.innerHTML = `
                <div class="flex justify-between items-center">
                    <span class="text-xs font-extrabold uppercase text-[#164a3a] tracking-wider">Kategori #${categoryCount + 1}</span>
                    <button type="button" onclick="this.closest('.category-row').remove()" class="text-xs font-bold text-red-600 hover:underline flex items-center gap-1 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">delete</span> Hapus
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Nama Kategori</label>
                        <input type="text" name="kategori[${categoryCount}][nama_kategori]" placeholder="misal: 21K" 
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Jarak (KM)</label>
                        <input type="text" name="kategori[${categoryCount}][jarak]" placeholder="21" 
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Harga Tiket (Rp)</label>
                        <input type="number" name="kategori[${categoryCount}][harga]" placeholder="500000" 
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Kuota Peserta</label>
                        <input type="number" name="kategori[${categoryCount}][kuota]" placeholder="150" 
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                </div>
            `;
            container.appendChild(newRow);
            categoryCount++;
        }
    </script>
</x-organizer-layout>
