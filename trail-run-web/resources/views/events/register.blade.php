<x-app-layout>
    <div class="w-full pt-6 pb-16 bg-[#f9f9ff] min-h-screen">
        <div class="max-w-4xl mx-auto px-4 md:px-8">
            
            <!-- Event Title Header Banner -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#164a3a]">Formulir Pendaftaran Resmi</span>
                    <h1 class="text-2xl md:text-3xl font-black text-[#151c27] mt-1">{{ $event->nama_event }}</h1>
                    <p class="text-xs text-[#404944] mt-1 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-[#164a3a]">calendar_today</span>
                        {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}
                        •
                        <span class="material-symbols-outlined text-[16px] text-[#164a3a]">location_on</span>
                        {{ $event->lokasi }}
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs font-semibold text-[#164a3a] bg-[#e7eefe] px-3.5 py-2 rounded-full">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Organized by {{ $event->organizer->nama_organizer ?? 'TrailHub Official' }}</span>
                </div>
            </div>

            <!-- Stepper Indicator Matching Stitch Screen Design -->
            <div class="w-full bg-white p-5 rounded-2xl border border-gray-200 shadow-sm mb-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="stepper-indicator">
                    <!-- Step 1 -->
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-[#e7eefe] border-2 border-[#164a3a]" id="step-tab-1">
                        <div class="w-8 h-8 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-xs" id="step-badge-1">1</div>
                        <div class="min-w-0">
                            <p class="text-[10px] uppercase font-bold text-[#164a3a]" id="step-label-sub-1">Langkah 1</p>
                            <p class="text-xs font-bold text-[#151c27] truncate">Data Peserta</p>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-[#f9f9ff] border border-[#c0c9c3]/40 opacity-70" id="step-tab-2">
                        <div class="w-8 h-8 rounded-full bg-[#dce2f3] text-[#404944] flex items-center justify-center font-bold text-xs shrink-0" id="step-badge-2">2</div>
                        <div class="min-w-0">
                            <p class="text-[10px] uppercase font-bold text-[#404944]" id="step-label-sub-2">Langkah 2</p>
                            <p class="text-xs font-bold text-[#404944] truncate">Kontak & Medis</p>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-[#f9f9ff] border border-[#c0c9c3]/40 opacity-70" id="step-tab-3">
                        <div class="w-8 h-8 rounded-full bg-[#dce2f3] text-[#404944] flex items-center justify-center font-bold text-xs shrink-0" id="step-badge-3">3</div>
                        <div class="min-w-0">
                            <p class="text-[10px] uppercase font-bold text-[#404944]" id="step-label-sub-3">Langkah 3</p>
                            <p class="text-xs font-bold text-[#404944] truncate">Review & Waiver</p>
                        </div>
                    </div>
                    <!-- Step 4 -->
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-[#f9f9ff] border border-[#c0c9c3]/40 opacity-60" id="step-tab-4">
                        <div class="w-8 h-8 rounded-full bg-[#dce2f3] text-[#404944] flex items-center justify-center font-bold text-xs shrink-0">4</div>
                        <div class="min-w-0">
                            <p class="text-[10px] uppercase font-bold text-[#404944]">Langkah 4</p>
                            <p class="text-xs font-bold text-[#404944] truncate">Pembayaran</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 md:p-10 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-4 rounded-xl font-semibold text-sm mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('registrations.store') }}" method="POST" id="multi-step-form">
                    @csrf
                    
                    <!-- Hidden Input Category ID -->
                    <input type="hidden" name="event_category_id" id="event_category_id" value="{{ $selectedCategory->id }}">

                    <!-- STEP 1: Data Peserta (Identitas Pelari) -->
                    <div id="step-content-1" class="space-y-8">
                        <!-- Category Selected Badge Summary -->
                        <div class="bg-[#f0f3ff] p-4 sm:p-5 rounded-xl border border-[#dce2f3] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#164a3a] text-white flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">directions_run</span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#404944]">Kategori Lomba Terpilih</span>
                                    <h3 class="text-lg font-black text-[#164a3a]">{{ $selectedCategory->nama_kategori }} ({{ $selectedCategory->jarak }}K)</h3>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-xl font-black text-[#003325]">Rp {{ number_format($selectedCategory->harga, 0, ',', '.') }}</span>
                                <a href="{{ route('events.show', $event) }}" class="text-xs text-[#164a3a] font-semibold hover:underline bg-white px-3 py-1.5 rounded-full border border-gray-200 shadow-xs">Ganti Kategori</a>
                            </div>
                        </div>

                        <!-- Personal Info Form -->
                        <div class="space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-xl font-black text-[#151c27]">Identitas Pelari</h2>
                                    <p class="text-xs text-[#404944] mt-0.5">Pastikan data sesuai dengan kartu identitas resmi (KTP/Paspor).</p>
                                </div>
                                <span class="material-symbols-outlined text-[#9dd1bc] text-[32px]">badge</span>
                            </div>
                            
                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-bold text-[#151c27]">Nama Lengkap (Sesuai KTP/Paspor) <span class="text-red-500">*</span></label>
                                <input type="text" id="input_nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', auth()->user()->name ?? '') }}" 
                                       placeholder="Contoh: Alex Mercer"
                                       class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all" required>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Tanggal Lahir <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <input type="date" id="input_tanggal_lahir" name="tanggal_lahir" 
                                               class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all appearance-none" required>
                                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[#404944] pointer-events-none text-[20px]">calendar_today</span>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select id="input_jenis_kelamin" name="jenis_kelamin" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all appearance-none cursor-pointer" required>
                                            <option value="L">Laki-laki (Male)</option>
                                            <option value="P">Perempuan (Female)</option>
                                        </select>
                                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[#404944] pointer-events-none text-[20px]">expand_more</span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Blood Type Radio Options -->
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Golongan Darah <span class="text-red-500 text-[11px] font-normal">*Safety Critical</span></label>
                                    <div class="grid grid-cols-4 gap-2">
                                        <label class="cursor-pointer relative">
                                            <input class="peer sr-only blood-type-radio" name="golongan_darah" type="radio" value="A" checked/>
                                            <div class="w-full py-2.5 text-center rounded-lg bg-[#f9f9ff] border border-[#c0c9c3]/40 font-semibold text-xs text-[#404944] peer-checked:bg-[#164a3a] peer-checked:text-white peer-checked:border-[#164a3a] hover:bg-[#e7eefe] transition-colors">A</div>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input class="peer sr-only blood-type-radio" name="golongan_darah" type="radio" value="B"/>
                                            <div class="w-full py-2.5 text-center rounded-lg bg-[#f9f9ff] border border-[#c0c9c3]/40 font-semibold text-xs text-[#404944] peer-checked:bg-[#164a3a] peer-checked:text-white peer-checked:border-[#164a3a] hover:bg-[#e7eefe] transition-colors">B</div>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input class="peer sr-only blood-type-radio" name="golongan_darah" type="radio" value="AB"/>
                                            <div class="w-full py-2.5 text-center rounded-lg bg-[#f9f9ff] border border-[#c0c9c3]/40 font-semibold text-xs text-[#404944] peer-checked:bg-[#164a3a] peer-checked:text-white peer-checked:border-[#164a3a] hover:bg-[#e7eefe] transition-colors">AB</div>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input class="peer sr-only blood-type-radio" name="golongan_darah" type="radio" value="O"/>
                                            <div class="w-full py-2.5 text-center rounded-lg bg-[#f9f9ff] border border-[#c0c9c3]/40 font-semibold text-xs text-[#404944] peer-checked:bg-[#164a3a] peer-checked:text-white peer-checked:border-[#164a3a] hover:bg-[#e7eefe] transition-colors">O</div>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Ukuran Jersey (Unisex)</label>
                                    <div class="relative">
                                        <select id="input_ukuran_jersey" name="ukuran_jersey" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all appearance-none cursor-pointer" required>
                                            <option value="S">S (Small)</option>
                                            <option value="M" selected>M (Medium)</option>
                                            <option value="L">L (Large)</option>
                                            <option value="XL">XL (Extra Large)</option>
                                            <option value="XXL">XXL (Double Extra Large)</option>
                                        </select>
                                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[#404944] pointer-events-none text-[20px]">apparel</span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">No. Identitas (NIK/Passport) <span class="text-red-500">*</span></label>
                                    <input type="text" id="input_no_identitas" name="no_identitas" placeholder="Contoh: 32018877..." class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all" required>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">No. WhatsApp / Telepon <span class="text-red-500">*</span></label>
                                    <input type="text" id="input_no_hp" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp ?? '') }}" placeholder="Contoh: 08123456789" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all" required>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-[#c0c9c3]/30 flex items-center justify-between">
                            <a href="{{ route('events.show', $event) }}" class="text-sm font-semibold text-[#404944] hover:text-[#164a3a] flex items-center gap-1 transition-colors px-4 py-2.5 rounded-lg hover:bg-[#e7eefe]">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Batal
                            </a>
                            <button type="button" onclick="goToStep(2)" class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-8 py-3.5 rounded-full shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center gap-2 group cursor-pointer">
                                <span>Lanjut ke Kontak Darurat</span>
                                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: Kontak Darurat & Informasi Medis (Stitch Screen 3) -->
                    <div id="step-content-2" class="space-y-8 hidden">

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#059669]"></span>
                                <h3 class="font-bold text-[#10241c] text-lg">1. Kontak Darurat (Primary Contact)</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Nama Lengkap Kontak Darurat <span class="text-red-500">*</span></label>
                                    <input type="text" id="input_nama_darurat" name="nama_darurat" placeholder="Contoh: Kiano Victor" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Hubungan Keluarga <span class="text-red-500">*</span></label>
                                    <input type="text" id="input_hubungan_darurat" name="hubungan_darurat" placeholder="Contoh: Istri / Suami / Orang Tua" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">No. Telepon / WhatsApp Darurat <span class="text-red-500">*</span></label>
                                    <input type="text" id="input_no_hp_darurat" name="no_hp_darurat" placeholder="Contoh: 08997654321" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-[#c0c9c3]/30 pt-6 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#059669]"></span>
                                <h3 class="font-bold text-[#10241c] text-lg">2. Informasi Medis & Keselamatan Trail</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Pengalaman Trail Run / Finisher</label>
                                    <input type="text" id="input_pengalaman_trail" name="pengalaman_trail" placeholder="Contoh: Bromo Marathon 2024 - 21K Finisher" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-xs font-bold text-[#151c27]">Riwayat Penyakit / Alergi Obat (Opsional)</label>
                                    <input type="text" id="input_riwayat_penyakit" name="riwayat_penyakit" placeholder="Contoh: Asma ringan, Alergi Penisilin" class="w-full bg-[#f9f9ff] text-sm text-[#151c27] px-4 py-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all">
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-xs font-bold text-[#151c27]">Catatan Khusus untuk Tim Evakuasi Medis</label>
                                <textarea id="input_catatan_medis" name="catatan_medis" rows="2" placeholder="Tuliskan jika Anda membawa inhaler pribadi atau pernah alami riwayat cedera sendi..." class="w-full bg-[#f9f9ff] text-sm text-[#151c27] p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#164a3a] border border-[#c0c9c3]/40 hover:border-[#707974] transition-all"></textarea>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-[#c0c9c3]/30 flex items-center justify-between">
                            <button type="button" onclick="goToStep(1)" class="text-sm font-semibold text-[#404944] hover:text-[#164a3a] flex items-center gap-1 transition-colors px-4 py-2.5 rounded-lg hover:bg-[#e7eefe]">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Kembali ke Step 1
                            </button>
                            <button type="button" onclick="goToStep(3)" class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-8 py-3.5 rounded-full shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center gap-2 group cursor-pointer">
                                <span>Lanjut ke Review & Waiver</span>
                                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: Review Data & Legal Waiver (Stitch Screen 1) -->
                    <div id="step-content-3" class="space-y-8 hidden">
                        <div class="flex items-start gap-3 bg-[#e7eefe]/60 p-4 rounded-xl">
                            <span class="material-symbols-outlined text-[#164a3a] text-[24px]">fact_check</span>
                            <div>
                                <h3 class="font-bold text-[#151c27] text-base">Review Data & Pernyataan Pelepasan Tanggung Jawab</h3>
                                <p class="text-xs text-[#404944] mt-0.5">Periksa kembali seluruh kelengkapan registrasi Anda sebelum melanjutkan ke proses pembayaran resmi.</p>
                            </div>
                        </div>

                        <!-- Review Cards Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Event Summary Card -->
                            <div class="bg-[#f0f3ff] p-5 rounded-xl border border-[#dce2f3] flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#404944]">Acara Pilihan</span>
                                    <h4 class="text-xl font-bold text-[#164a3a] mt-1">{{ $event->nama_event }}</h4>
                                    <div class="mt-3 space-y-1 text-xs text-[#404944]">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[16px] text-[#164a3a]">calendar_today</span>
                                            <span>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[16px] text-[#164a3a]">location_on</span>
                                            <span>{{ $event->lokasi }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-[#c0c9c3]/40 flex justify-between items-center text-xs">
                                    <span class="font-bold text-[#151c27]">Kategori: <span id="rev-category-name" class="text-[#164a3a]">{{ $selectedCategory->nama_kategori }} ({{ $selectedCategory->jarak }}K)</span></span>
                                    <span id="rev-price" class="font-black text-sm text-[#003325]">Rp {{ number_format($selectedCategory->harga, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Participant Summary Card -->
                            <div class="bg-[#f0f3ff] p-5 rounded-xl border border-[#dce2f3] flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#404944]">Identitas Pelari</span>
                                        <button type="button" onclick="goToStep(1)" class="text-xs text-[#164a3a] font-semibold hover:underline">Ubah</button>
                                    </div>
                                    <h4 id="rev-nama-lengkap" class="text-base font-bold text-[#151c27]">-</h4>
                                    <div class="mt-2 space-y-1 text-xs text-[#404944]">
                                        <div class="flex justify-between">
                                            <span>No. HP/WhatsApp:</span>
                                            <span id="rev-no-hp" class="font-semibold text-[#151c27]">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Golongan Darah:</span>
                                            <span id="rev-golongan-darah" class="font-bold text-[#164a3a]">-</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Jersey Size:</span>
                                            <span id="rev-ukuran-jersey" class="font-semibold text-[#151c27]">-</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 p-2.5 bg-white rounded-lg border border-[#c0c9c3]/30 text-xs">
                                    <span class="text-[10px] uppercase font-bold text-[#404944] block">Kontak Darurat</span>
                                    <div class="flex justify-between items-center font-semibold text-[#151c27] mt-0.5">
                                        <span id="rev-nama-darurat">-</span>
                                        <span id="rev-no-hp-darurat" class="text-[#164a3a]">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Waiver Legal Scroll Container -->
                        <div class="bg-white p-6 rounded-xl border border-[#c0c9c3]/50 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[#164a3a]">shield</span>
                                <h4 class="font-bold text-[#151c27] text-sm uppercase tracking-wider">Pernyataan Pelepasan Tanggung Jawab (Waiver)</h4>
                            </div>
                            <div class="bg-[#f9f9ff] p-4 rounded-lg max-h-48 overflow-y-auto space-y-3 text-xs text-[#404944] leading-relaxed border border-[#c0c9c3]/30">
                                <div>
                                    <p class="font-bold text-[#164a3a] uppercase">1. Pengakuan Risiko Alam Terbuka</p>
                                    <p class="mt-1">Saya dengan sadar memahami bahwa lari lintas alam (trail running) pada rute {{ $event->nama_event }} melibatkan paparan medan alam bebas, perubahan cuaca ekstrim, serta risiko cedera fisik. Saya mengonfirmasi bahwa saya memiliki kebugaran fisik dan kesiapan mental yang memadai untuk berpartisipasi.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-[#164a3a] uppercase">2. Perlengkapan Wajib (Mandatory Gear)</p>
                                    <p class="mt-1">Saya bersedia membawa seluruh perlengkapan wajib yang ditentukan panitia TrailHub (termasuk hidrasi minimum 1L, peluit darurat, survival blanket, dan ponsel terisi penuh) sepanjang kompetisi berlangsung.</p>
                                </div>
                                <div>
                                    <p class="font-bold text-[#164a3a] uppercase">3. Pelepasan Tanggung Jawab & Penanganan Medis</p>
                                    <p class="mt-1">Dengan mendaftar, saya melepaskan panitia penyelenggara TrailHub dan sponsor dari tuntutan hukum atas cedera atau kecelakaan di luar kelalaian terbukti panitia. Saya memberi wewenang penuh kepada tim medis resmi untuk melakukan tindakan penanganan darurat yang dibutuhkan.</p>
                                </div>
                            </div>

                            <!-- Interactive Checkboxes -->
                            <div class="space-y-3 pt-2">
                                <label class="flex items-start gap-3 cursor-pointer select-none">
                                    <input type="checkbox" id="check-accuracy" class="w-4 h-4 mt-0.5 rounded text-[#164a3a] focus:ring-[#164a3a] cursor-pointer">
                                    <span class="text-xs text-[#151c27] leading-snug">
                                        Saya menyatakan bahwa seluruh data yang saya masukkan adalah <strong class="text-[#164a3a]">benar, akurat, dan sesuai dengan kartu identitas resmi</strong> (KTP/Paspor).
                                    </span>
                                </label>
                                <label class="flex items-start gap-3 cursor-pointer select-none">
                                    <input type="checkbox" id="check-waiver" class="w-4 h-4 mt-0.5 rounded text-[#164a3a] focus:ring-[#164a3a] cursor-pointer">
                                    <span class="text-xs text-[#151c27] leading-snug">
                                        Saya telah membaca, memahami secara utuh, dan menyetujui seluruh ketentuan <strong class="text-[#164a3a]">Syarat, Aturan Keselamatan, & Liability Waiver TrailHub</strong>.
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-[#c0c9c3]/30 flex items-center justify-between">
                            <button type="button" onclick="goToStep(2)" class="text-sm font-semibold text-[#404944] hover:text-[#164a3a] flex items-center gap-1 transition-colors px-4 py-2.5 rounded-lg hover:bg-[#e7eefe]">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Kembali ke Step 2
                            </button>
                            <button type="submit" id="btn-submit-registration" disabled class="bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm px-8 py-3.5 rounded-full shadow-md transition-all flex items-center gap-2 group opacity-50 cursor-not-allowed">
                                <span>Lanjut ke Pembayaran</span>
                                <span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;

        function goToStep(step) {
            // Validation for Step 1
            if (step === 2 && currentStep === 1) {
                const nama = document.getElementById('input_nama_lengkap').value.trim();
                const tgl = document.getElementById('input_tanggal_lahir').value.trim();
                const identitas = document.getElementById('input_no_identitas').value.trim();
                const hp = document.getElementById('input_no_hp').value.trim();

                if (!nama || !tgl || !identitas || !hp) {
                    alert('Mohon lengkapi seluruh data identitas wajib (Nama, Tanggal Lahir, NIK, No. WhatsApp).');
                    return;
                }
            }

            // Validation for Step 2
            if (step === 3 && currentStep === 2) {
                const namaDarurat = document.getElementById('input_nama_darurat').value.trim();
                const hubDarurat = document.getElementById('input_hubungan_darurat').value.trim();
                const hpDarurat = document.getElementById('input_no_hp_darurat').value.trim();

                if (!namaDarurat || !hubDarurat || !hpDarurat) {
                    alert('Mohon lengkapi seluruh data kontak darurat wajib.');
                    return;
                }

                // Populate Step 3 review summary data
                populateReviewData();
            }

            currentStep = step;

            // Hide all step content sections
            const step1 = document.getElementById('step-content-1');
            const step2 = document.getElementById('step-content-2');
            const step3 = document.getElementById('step-content-3');

            if (step1) step1.classList.add('hidden');
            if (step2) step2.classList.add('hidden');
            if (step3) step3.classList.add('hidden');

            // Show target step content
            const targetStep = document.getElementById(`step-content-${step}`);
            if (targetStep) targetStep.classList.remove('hidden');

            // Update Stepper tab styles
            updateStepperTabs(step);

            // Scroll to form top smoothly
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function updateStepperTabs(activeStep) {
            for (let i = 1; i <= 3; i++) {
                const tab = document.getElementById(`step-tab-${i}`);
                const badge = document.getElementById(`step-badge-${i}`);
                const sub = document.getElementById(`step-label-sub-${i}`);

                if (tab && badge && sub) {
                    if (i < activeStep) {
                        // Completed step
                        tab.className = "flex items-center gap-3 p-3 rounded-xl bg-[#e7eefe] border border-[#164a3a]/40";
                        badge.className = "w-8 h-8 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-xs shrink-0";
                        badge.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span>';
                        sub.className = "text-[10px] uppercase font-bold text-[#164a3a]";
                        sub.textContent = "Selesai";
                    } else if (i === activeStep) {
                        // Active step
                        tab.className = "flex items-center gap-3 p-3 rounded-xl bg-white shadow-sm border-2 border-[#164a3a]";
                        badge.className = "w-8 h-8 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-xs shrink-0";
                        badge.textContent = i;
                        sub.className = "text-[10px] uppercase font-bold text-[#164a3a]";
                        sub.textContent = `Step ${i} Aktif`;
                    } else {
                        // Future step
                        tab.className = "flex items-center gap-3 p-3 rounded-xl bg-[#f9f9ff] border border-[#c0c9c3]/40 opacity-70";
                        badge.className = "w-8 h-8 rounded-full bg-[#dce2f3] text-[#404944] flex items-center justify-center font-bold text-xs shrink-0";
                        badge.textContent = i;
                        sub.className = "text-[10px] uppercase font-bold text-[#404944]";
                        sub.textContent = `Langkah ${i}`;
                    }
                }
            }
        }

        function populateReviewData() {
            document.getElementById('rev-nama-lengkap').textContent = document.getElementById('input_nama_lengkap').value;
            document.getElementById('rev-no-hp').textContent = document.getElementById('input_no_hp').value;
            document.getElementById('rev-ukuran-jersey').textContent = document.getElementById('input_ukuran_jersey').value;
            
            const selectedBlood = document.querySelector('.blood-type-radio:checked');
            document.getElementById('rev-golongan-darah').textContent = selectedBlood ? selectedBlood.value : 'A';

            document.getElementById('rev-nama-darurat').textContent = document.getElementById('input_nama_darurat').value + ' (' + document.getElementById('input_hubungan_darurat').value + ')';
            document.getElementById('rev-no-hp-darurat').textContent = document.getElementById('input_no_hp_darurat').value;
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Checkbox validation for Step 3 submit button
            const checkAccuracy = document.getElementById('check-accuracy');
            const checkWaiver = document.getElementById('check-waiver');
            const btnSubmit = document.getElementById('btn-submit-registration');

            function toggleSubmitButton() {
                if (checkAccuracy.checked && checkWaiver.checked) {
                    btnSubmit.removeAttribute('disabled');
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                    btnSubmit.classList.add('hover:bg-[#e06c15]', 'hover:shadow-lg', 'hover:scale-[1.02]', 'cursor-pointer');
                } else {
                    btnSubmit.setAttribute('disabled', 'true');
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                    btnSubmit.classList.remove('hover:bg-[#e06c15]', 'hover:shadow-lg', 'hover:scale-[1.02]', 'cursor-pointer');
                }
            }

            if (checkAccuracy && checkWaiver && btnSubmit) {
                checkAccuracy.addEventListener('change', toggleSubmitButton);
                checkWaiver.addEventListener('change', toggleSubmitButton);
            }
        });
    </script>
</x-app-layout>
