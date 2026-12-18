<x-admin-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Monitoring Peserta</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Data Pendaftaran</h1>
        </div>
    </div>

    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-5">
        <form action="{{ route('admin.registrations.index') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode pendaftaran..." class="flex-1 min-w-[200px] rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
            <select name="status" class="rounded-xl border-[#b8d1c4] bg-[#f4f9f6] text-sm focus:border-[#164a3a] focus:ring-[#9dd1bc]">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Unpaid)</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="bg-[#164a3a] hover:bg-[#003325] text-white font-bold px-5 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-colors cursor-pointer">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                    <tr>
                        <th class="p-3 rounded-l-lg">Kode</th>
                        <th class="p-3">Nama Peserta</th>
                        <th class="p-3">Event</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Total Biaya</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 rounded-r-lg">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($registrations as $reg)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="p-3 font-mono font-bold text-[#10241c] whitespace-nowrap">{{ $reg->kode_pendaftaran }}</td>
                            <td class="p-3 font-bold text-[#10241c]">{{ $reg->participant->nama_lengkap ?? $reg->user->name ?? 'N/A' }}</td>
                            <td class="p-3 font-semibold text-[#10241c]">{{ $reg->eventCategory->event->nama_event ?? '-' }}</td>
                            <td class="p-3 font-bold text-[#164a3a]">{{ $reg->eventCategory->nama_kategori ?? '-' }}</td>
                            <td class="p-3 font-bold text-[#003325] whitespace-nowrap">Rp {{ number_format($reg->total_harga, 0, ',', '.') }}</td>
                            <td class="p-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $reg->status == 'paid' || $reg->status == 'confirmed' ? 'bg-[#003325] text-white' : ($reg->status == 'expired' ? 'bg-red-100 text-red-800' : 'bg-[#d8ede2] text-[#164a3a]') }}">
                                    {{ $reg->status == 'pending' ? 'PENDING (UNPAID)' : $reg->status }}
                                </span>
                            </td>
                            <td class="p-3 text-xs text-[#3f5249] whitespace-nowrap">{{ $reg->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-[#3f5249]">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $registrations->links() }}
        </div>
    </div>
</x-admin-layout>
