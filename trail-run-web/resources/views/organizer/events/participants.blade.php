<x-organizer-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Daftar Peserta</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">{{ $event->nama_event }}</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('organizer.events.index') }}" class="inline-flex items-center gap-1.5 bg-white border border-[#cde0d5] text-[#164a3a] hover:bg-[#ebf5ef] px-4 py-2.5 rounded-full text-xs font-bold transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali</span>
            </a>
            <a href="{{ route('organizer.events.export-participants', $event) }}" class="bg-[#164a3a] hover:bg-[#003325] text-white text-xs font-bold px-4 py-2.5 rounded-full shadow-sm transition-all inline-flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">download</span>
                <span>Ekspor Manifest (CSV)</span>
            </a>
        </div>
    </div>

    <!-- Jersey Size Distribution Summary -->
    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-3">
        <div class="flex items-center gap-2 pb-2 border-b border-[#cde0d5]/70">
            <span class="material-symbols-outlined text-[#164a3a] text-[20px]">checkroom</span>
            <h3 class="font-bold text-sm text-[#10241c]">Rekapitulasi Ukuran Jersey Peserta</h3>
        </div>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                <div class="bg-[#f4f9f6] p-3 rounded-xl border border-[#cde0d5] text-center">
                    <span class="text-xs font-bold text-[#3f5249] block">Size {{ $size }}</span>
                    <span class="text-xl font-black text-[#164a3a] mt-0.5 block">{{ $jerseySummary[$size] ?? 0 }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="animate-fade-up bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                    <tr>
                        <th class="p-3 rounded-l-lg">Kode Pendaftaran</th>
                        <th class="p-3">Nama Peserta</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">No. Identitas</th>
                        <th class="p-3">No. HP</th>
                        <th class="p-3">Status Bayar</th>
                        <th class="p-3 rounded-r-lg">Status Check-in</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($registrations as $reg)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="p-3 font-mono font-bold text-[#10241c] whitespace-nowrap">{{ $reg->kode_pendaftaran }}</td>
                            <td class="p-3 font-bold text-[#10241c]">{{ $reg->participant->nama_lengkap ?? $reg->user->name ?? 'N/A' }}</td>
                            <td class="p-3 text-[#164a3a] font-bold">{{ $reg->eventCategory->nama_kategori ?? '-' }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $reg->participant->no_identitas ?? '-' }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $reg->participant->no_hp ?? '-' }}</td>
                            <td class="p-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $reg->status == 'paid' || $reg->status == 'confirmed' ? 'bg-[#003325] text-white' : ($reg->status == 'expired' ? 'bg-red-100 text-red-800' : 'bg-[#d8ede2] text-[#164a3a]') }}">
                                    {{ $reg->status == 'pending' ? 'PENDING (UNPAID)' : $reg->status }}
                                </span>
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @if($reg->ticket && $reg->ticket->status == 'checked_in')
                                    <span class="px-2.5 py-1 rounded-full bg-[#059669] text-white font-bold text-xs">CHECKED-IN</span>
                                @else
                                    <span class="text-xs text-[#3f5249]">Belum Check-in</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-[#3f5249]">Belum ada peserta yang mendaftar di event ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $registrations->links() }}
        </div>
    </div>
</x-organizer-layout>
