<x-organizer-layout>
    <!-- Top Header & Breadcrumb -->
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-5 sm:p-6 rounded-2xl shadow-xs border border-[#cde0d5]">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-[#059669]">Organizer Dashboard</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] mt-1 tracking-tight">Edit Event Trail Run</h1>
        </div>
        <a href="{{ route('organizer.events.index') }}" class="inline-flex items-center gap-2 bg-[#ebf5ef] text-[#164a3a] hover:bg-[#d8ede2] px-4 py-2 rounded-full text-xs font-bold transition-all">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Batal & Kembali</span>
        </a>
    </div>

    <!-- Error Alerts -->
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-xs font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-red-600 text-[20px]">warning</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Form Card -->
    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-10 shadow-sm border border-[#cde0d5] relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

        <form action="{{ route('organizer.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div class="flex items-center gap-3 pb-3 border-b border-[#cde0d5]">
                    <div class="w-10 h-10 rounded-xl bg-[#ebf5ef] text-[#164a3a] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[22px]">edit</span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-base text-[#10241c]">Perbarui Detail Event</h3>
                        <p class="text-xs text-[#3f5249]">Ubah informasi venue, jadwal, atau banner event ini.</p>
                    </div>
                </div>

                <!-- Nama Event -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Nama Event Trail Run</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">directions_run</span>
                        <input type="text" name="nama_event" value="{{ old('nama_event', $event->nama_event) }}" 
                               class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                    </div>
                </div>

                <!-- Lokasi Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Lokasi (Kota / Provinsi)</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">location_on</span>
                            <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Alamat Lengkap Venue</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">map</span>
                            <input type="text" name="alamat" value="{{ old('alamat', $event->alamat) }}" 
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
                            <input type="datetime-local" name="tanggal_mulai" value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($event->tanggal_mulai)->format('Y-m-d\TH:i')) }}" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Tanggal & Waktu Selesai</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-4 text-[#3f5249]/60 text-[20px]">event_available</span>
                            <input type="datetime-local" name="tanggal_selesai" value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($event->tanggal_selesai)->format('Y-m-d\TH:i')) }}" 
                                   class="w-full h-[50px] pl-[46px] pr-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Deskripsi Lengkap Event</label>
                    <textarea name="deskripsi" rows="4" 
                              class="w-full p-4 bg-[#f4f9f6] border border-[#b8d1c4] rounded-xl text-sm text-[#10241c] focus:outline-none focus:bg-white focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc] transition-all" required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                </div>

                <!-- Banner Upload -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider">Banner Event (Opsional Ubah)</label>
                    @if($event->banner)
                        <div class="flex items-center gap-4 bg-[#ebf5ef] p-3 rounded-xl border border-[#cde0d5] mb-2">
                            <img src="{{ $event->banner_url }}" alt="Banner Current" class="w-32 h-20 object-cover rounded-lg border border-[#cde0d5] shadow-xs">
                            <span class="text-xs text-[#3f5249] font-semibold">Banner saat ini aktif</span>
                        </div>
                    @endif

                    <div class="p-6 bg-[#f4f9f6] border-2 border-dashed border-[#b8d1c4] rounded-xl text-center hover:border-[#164a3a] transition-all">
                        <span class="material-symbols-outlined text-[36px] text-[#164a3a] mb-2">add_photo_alternate</span>
                        <p class="text-xs text-[#3f5249] font-medium mb-3">Upload banner baru jika ingin mengganti (JPG, PNG, WEBP - Max 5MB)</p>
                        <input type="file" name="banner" accept="image/*" class="text-xs text-[#3f5249] file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#164a3a] file:text-white hover:file:bg-[#003325] cursor-pointer">
                    </div>
                </div>
            </div>

            <!-- Section 2: Edit Kategori Lomba -->
            <div class="space-y-6 pt-6 border-t border-[#cde0d5]">
                <div class="flex flex-wrap justify-between items-center gap-3 pb-3 border-b border-[#cde0d5]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#d8ede2] text-[#164a3a] flex items-center justify-center font-bold">
                            <span class="material-symbols-outlined text-[22px]">format_list_bulleted</span>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-base text-[#10241c]">Kategori Lomba & Kuota</h3>
                            <p class="text-xs text-[#3f5249]">Perbarui harga, kuota, atau tambahkan kategori baru untuk event ini.</p>
                        </div>
                    </div>
                    <button type="button" onclick="addEditCategoryRow()" class="inline-flex items-center gap-1.5 bg-[#164a3a] hover:bg-[#003325] text-white text-xs font-bold px-4 py-2 rounded-full shadow-xs transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">add</span>
                        <span>Tambah Kategori</span>
                    </button>
                </div>

                <div id="edit-categories-container" class="space-y-4">
                    @foreach($event->categories as $index => $cat)
                        <div class="category-row bg-[#f4f9f6] p-5 rounded-2xl border border-[#cde0d5] space-y-4">
                            <input type="hidden" name="kategori[{{ $index }}][id]" value="{{ $cat->id }}">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-extrabold uppercase text-[#164a3a] tracking-wider">Kategori #{{ $index + 1 }}</span>
                                <span class="text-[11px] font-semibold text-[#3f5249]">Tersisa: {{ $cat->kuota_tersedia }}/{{ $cat->kuota }}</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Nama Kategori</label>
                                    <input type="text" name="kategori[{{ $index }}][nama_kategori]" value="{{ old("kategori.$index.nama_kategori", $cat->nama_kategori) }}"
                                           class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Jarak (KM)</label>
                                    <input type="text" name="kategori[{{ $index }}][jarak]" value="{{ old("kategori.$index.jarak", $cat->jarak) }}"
                                           class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Harga Tiket (Rp)</label>
                                    <input type="number" name="kategori[{{ $index }}][harga]" value="{{ old("kategori.$index.harga", (int) $cat->harga) }}"
                                           class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Total Kuota</label>
                                    <input type="number" name="kategori[{{ $index }}][kuota]" value="{{ old("kategori.$index.kuota", $cat->kuota) }}" min="1"
                                           class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-[#cde0d5]">
                <button type="submit" class="w-full h-[54px] bg-[#164a3a] hover:bg-[#003325] text-white font-extrabold text-sm rounded-xl uppercase tracking-widest shadow-lg hover:shadow-xl hover:-translate-y-[1px] active:translate-y-0 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                    <span>Perbarui Data Event</span>
                    <span class="material-symbols-outlined text-[20px]">save</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        let editCategoryCount = {{ $event->categories->count() }};

        function addEditCategoryRow() {
            const container = document.getElementById('edit-categories-container');
            const newRow = document.createElement('div');
            newRow.className = 'category-row bg-[#f4f9f6] p-5 rounded-2xl border border-[#cde0d5] space-y-4';
            newRow.innerHTML = `
                <div class="flex justify-between items-center">
                    <span class="text-xs font-extrabold uppercase text-[#164a3a] tracking-wider">Kategori Baru #${editCategoryCount + 1}</span>
                    <button type="button" onclick="this.closest('.category-row').remove()" class="text-xs font-bold text-red-600 hover:underline flex items-center gap-1 cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">delete</span> Hapus
                    </button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Nama Kategori</label>
                        <input type="text" name="kategori[${editCategoryCount}][nama_kategori]" placeholder="misal: 21K"
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Jarak (KM)</label>
                        <input type="text" name="kategori[${editCategoryCount}][jarak]" placeholder="21"
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Harga Tiket (Rp)</label>
                        <input type="number" name="kategori[${editCategoryCount}][harga]" placeholder="500000"
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#3f5249] mb-1 uppercase">Total Kuota</label>
                        <input type="number" name="kategori[${editCategoryCount}][kuota]" placeholder="150" min="1"
                               class="w-full h-[46px] px-3 bg-white border border-[#b8d1c4] rounded-lg text-sm text-[#10241c] focus:ring-2 focus:ring-[#9dd1bc] outline-none" required>
                    </div>
                </div>
            `;
            container.appendChild(newRow);
            editCategoryCount++;
        }
    </script>
</x-organizer-layout>
