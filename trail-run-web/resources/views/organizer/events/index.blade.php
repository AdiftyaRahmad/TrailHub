<x-organizer-layout>
    <div class="animate-fade-up flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">Manajemen Event</span>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight mt-0.5">Event Trail Run Saya</h1>
        </div>
        <a href="{{ route('organizer.events.create') }}" class="bg-[#059669] hover:bg-[#047857] text-white font-bold px-5 py-2.5 rounded-full shadow-sm hover:shadow-md text-xs inline-flex items-center gap-1.5 transition-all">
            <span class="material-symbols-outlined text-[18px]">add_circle</span>
            <span>Buat Event Baru</span>
        </a>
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
                        <th class="p-3 rounded-l-lg">Nama Event</th>
                        <th class="p-3">Lokasi</th>
                        <th class="p-3">Tanggal Mulai</th>
                        <th class="p-3">Kategori Lomba</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 rounded-r-lg text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($events as $event)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="p-3 font-bold text-[#10241c]">{{ $event->nama_event }}</td>
                            <td class="p-3 text-[#3f5249]">{{ $event->lokasi }}</td>
                            <td class="p-3 text-[#3f5249] whitespace-nowrap">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</td>
                            <td class="p-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($event->categories as $c)
                                        <span class="bg-[#ebf5ef] text-[#164a3a] text-xs px-2.5 py-0.5 rounded-full font-bold">{{ $c->nama_kategori }} ({{ $c->jarak }}K)</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase 
                                    {{ $event->status == 'published' ? 'bg-[#003325] text-white' : ($event->status == 'draft' ? 'bg-[#d8ede2] text-[#164a3a]' : 'bg-red-100 text-red-800') }}">
                                    {{ $event->status == 'draft' ? 'MENUNGGU APPROVAL' : strtoupper($event->status) }}
                                </span>
                            </td>
                            <td class="p-3">
                                <div class="flex justify-end items-center gap-3 whitespace-nowrap">
                                    <a href="{{ route('organizer.events.participants', $event) }}" class="text-[#059669] hover:text-[#164a3a] font-bold hover:underline text-xs">Peserta</a>
                                    <a href="{{ route('organizer.events.edit', $event) }}" class="text-[#164a3a] hover:text-[#003325] font-bold hover:underline text-xs">Edit</a>
                                    <form action="{{ route('organizer.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold text-xs hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-[#3f5249]">Anda belum membuat event apapun.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>
</x-organizer-layout>
