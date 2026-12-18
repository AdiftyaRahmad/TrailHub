<x-app-layout>
    <div class="py-10 sm:py-12 bg-[#f4f9f6] min-h-screen flex items-center justify-center px-4">
        <div class="max-w-lg w-full mx-auto animate-fade-up">
            <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-[#cde0d5] relative overflow-hidden space-y-6">
                <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-[#003325] via-[#10b981] to-[#b9eed7]"></div>

                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#059669]">Mitra Penyelenggara</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-1">Daftar Jadi Organizer</h1>
                    <p class="text-sm text-[#3f5249] mt-1.5 leading-relaxed">Daftarkan organisasi Anda untuk mempublikasikan event trail run dan mengelola peserta di TRAILHUB.</p>
                </div>

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('organizer.register-submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider mb-1.5">Nama Penyelenggara / Organizer</label>
                        <input type="text" name="nama_organizer" value="{{ old('nama_organizer') }}" placeholder="misal: RunWild Events" class="w-full rounded-xl border border-[#b8d1c4] bg-[#f4f9f6] px-4 py-3 text-sm text-[#10241c] placeholder:text-gray-400 focus:bg-white focus:ring-2 focus:ring-[#9dd1bc] focus:border-[#164a3a] transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider mb-1.5">No. Kontak / WhatsApp Official</label>
                        <input type="text" name="kontak" value="{{ old('kontak') }}" placeholder="08123456789" class="w-full rounded-xl border border-[#b8d1c4] bg-[#f4f9f6] px-4 py-3 text-sm text-[#10241c] placeholder:text-gray-400 focus:bg-white focus:ring-2 focus:ring-[#9dd1bc] focus:border-[#164a3a] transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider mb-1.5">Deskripsi Ringkas Organizer</label>
                        <textarea name="deskripsi" rows="4" placeholder="Jelaskan latar belakang organisasi Anda..." class="w-full rounded-xl border border-[#b8d1c4] bg-[#f4f9f6] px-4 py-3 text-sm text-[#10241c] placeholder:text-gray-400 focus:bg-white focus:ring-2 focus:ring-[#9dd1bc] focus:border-[#164a3a] transition-all">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#3f5249] uppercase tracking-wider mb-1.5">Logo Organizer (Opsional)</label>
                        <input type="file" name="logo" accept="image/*" class="w-full text-xs text-[#3f5249] file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#164a3a] file:text-white hover:file:bg-[#003325] cursor-pointer">
                    </div>

                    <button type="submit" class="w-full bg-[#059669] hover:bg-[#047857] text-white font-bold py-3.5 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-xs uppercase tracking-wider mt-2 cursor-pointer">
                        Daftar Sebagai Organizer
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
