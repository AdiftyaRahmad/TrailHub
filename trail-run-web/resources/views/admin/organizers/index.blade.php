<x-admin-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Verifikasi Mitra</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Kelola Organizers & Approval</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-[#d1fae5] border border-[#6ee7b7] text-[#065f46] px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                    <tr>
                        <th class="p-3 rounded-l-lg">Nama Organizer</th>
                        <th class="p-3">User Pemilik</th>
                        <th class="p-3">Kontak</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 rounded-r-lg text-right">Aksi / Approval</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($organizers as $org)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="p-3 font-bold text-[#10241c]">{{ $org->nama_organizer }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $org->user->name ?? 'N/A' }} ({{ $org->user->email ?? '' }})</td>
                            <td class="p-3 text-[#3f5249]">{{ $org->kontak ?? '-' }}</td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase 
                                    {{ $org->status == 'active' ? 'bg-[#003325] text-white' : ($org->status == 'pending' ? 'bg-[#d8ede2] text-[#164a3a]' : 'bg-red-100 text-red-800') }}">
                                    {{ $org->status }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="flex justify-end items-center gap-2">
                                    @if($org->status == 'pending')
                                        <form action="{{ route('admin.organizers.approve', $org) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-[#164a3a] hover:bg-[#003325] text-white font-bold px-3 py-1.5 rounded-lg text-xs cursor-pointer transition-colors">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.organizers.reject', $org) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-3 py-1.5 rounded-lg text-xs cursor-pointer transition-colors">
                                                Reject
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.organizers.destroy', $org) }}" method="POST" onsubmit="return confirm('Hapus organizer ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold text-xs hover:underline px-2 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-[#3f5249]">Belum ada data organizer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $organizers->links() }}
        </div>
    </div>
</x-admin-layout>
