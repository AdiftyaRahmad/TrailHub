<x-organizer-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Aplikasi Mobile Scanner</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Kelola Petugas Check-in</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-[#d1fae5] border border-[#6ee7b7] text-[#065f46] px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add Officer Form -->
        <div class="animate-fade-up bg-white rounded-2xl p-6 shadow-sm border border-[#cde0d5] space-y-4 h-max">
            <h3 class="font-bold text-base text-[#10241c] border-b border-[#cde0d5]/70 pb-3">Tambah Petugas Check-in Baru</h3>
            
            <form action="{{ route('organizer.officers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#3f5249] mb-1 uppercase tracking-wider">Nama Petugas</label>
                    <input type="text" name="name" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#3f5249] mb-1 uppercase tracking-wider">Email Petugas (Login Mobile)</label>
                    <input type="email" name="email" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#3f5249] mb-1 uppercase tracking-wider">Password</label>
                    <input type="password" name="password" class="w-full rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]" required>
                </div>
                <button type="submit" class="w-full bg-[#164a3a] hover:bg-[#003325] text-white font-bold py-3 px-4 rounded-xl text-xs uppercase tracking-wider transition shadow-sm cursor-pointer">
                    + Buat Akun Petugas
                </button>
            </form>
        </div>

        <!-- Officers List -->
        <div class="animate-fade-up animate-delay-100 lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-[#cde0d5] space-y-4">
            <h3 class="font-bold text-base text-[#10241c] border-b border-[#cde0d5]/70 pb-3">Daftar Petugas Check-in Saya</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                        <tr>
                            <th class="p-3 rounded-l-lg">Nama</th>
                            <th class="p-3">Email</th>
                            <th class="p-3 rounded-r-lg text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#cde0d5]/50">
                        @forelse($officers as $off)
                            <tr class="hover:bg-[#f4f9f6] transition-colors">
                                <td class="p-3 font-bold text-[#10241c]">{{ $off->user->name ?? 'N/A' }}</td>
                                <td class="p-3 text-[#3f5249]">{{ $off->user->email ?? '-' }}</td>
                                <td class="p-3 text-right">
                                    <form action="{{ route('organizer.officers.destroy', $off) }}" method="POST" onsubmit="return confirm('Hapus petugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold text-xs hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-6 text-center text-[#3f5249]">Belum ada petugas check-in.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-organizer-layout>
