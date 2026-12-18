<x-organizer-layout>
    @if($organizer->status === 'pending')
        <div class="animate-fade-up bg-[#ebf5ef] border border-[#9dd1bc] text-[#10241c] rounded-2xl p-5 flex items-start sm:items-center gap-4 shadow-xs">
            <span class="material-symbols-outlined text-[#164a3a] text-[28px] shrink-0">pending_actions</span>
            <div>
                <h4 class="font-bold text-sm text-[#164a3a]">Status Pendaftaran Organizer: Menunggu Persetujuan (Pending Approval)</h4>
                <p class="text-xs text-[#3f5249] mt-0.5">Pendaftaran organisasi Anda sedang ditinjau oleh Admin. Setelah disetujui, Anda dapat langsung mempublikasikan event trail run baru.</p>
            </div>
        </div>
    @endif

    <!-- Page Header -->
    <div class="animate-fade-up flex flex-col gap-1">
        <span class="text-xs font-bold text-[#059669] uppercase tracking-widest">{{ $organizer->nama_organizer ?? 'Organizer' }}</span>
        <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight">Overview Dashboard</h1>
        <p class="text-sm sm:text-base text-[#3f5249]">Pantau performa event, peserta terdaftar, progres check-in, dan penjualan tiket Anda.</p>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Event -->
        <div class="smooth-card animate-fade-up bg-white p-6 rounded-2xl shadow-sm border border-[#cde0d5] flex flex-col gap-4">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold text-[#3f5249] uppercase tracking-wider">Total Event Saya</span>
                <span class="material-symbols-outlined text-[#164a3a] bg-[#ebf5ef] p-2 rounded-xl text-[20px]">calendar_month</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-[#10241c]">{{ number_format($stats['total_events']) }}</span>
            </div>
        </div>

        <!-- Total Peserta -->
        <div class="smooth-card animate-fade-up animate-delay-100 bg-white p-6 rounded-2xl shadow-sm border border-[#cde0d5] flex flex-col gap-4">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold text-[#3f5249] uppercase tracking-wider">Peserta Lunas</span>
                <span class="material-symbols-outlined text-[#164a3a] bg-[#ebf5ef] p-2 rounded-xl text-[20px]">groups</span>
            </div>
            <div class="flex items-baseline gap-2 flex-wrap">
                <span class="text-3xl font-black text-[#164a3a]">{{ number_format($stats['total_participants']) }}</span>
                <span class="text-xs text-[#3f5249] font-medium">({{ number_format($stats['total_registrations']) }} registrasi)</span>
            </div>
        </div>

        <!-- Live Check-in Analytics -->
        <div class="smooth-card animate-fade-up animate-delay-200 bg-white p-6 rounded-2xl shadow-sm border border-[#cde0d5] flex flex-col gap-3">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold text-[#3f5249] uppercase tracking-wider">Live Check-in</span>
                <span class="material-symbols-outlined text-[#164a3a] bg-[#d8ede2] p-2 rounded-xl text-[20px]">qr_code_scanner</span>
            </div>
            <div class="flex flex-col gap-2">
                <div class="flex justify-between items-baseline">
                    <span class="text-2xl font-black text-[#10241c]">{{ $stats['total_checked_in'] }} <span class="text-xs font-normal text-[#3f5249]">/ {{ $stats['total_participants'] }}</span></span>
                    <span class="text-xs font-bold text-[#065f46] bg-[#d1fae5] px-2.5 py-0.5 rounded-full">{{ $stats['checkin_percentage'] }}%</span>
                </div>
                <div class="w-full bg-[#ebf5ef] h-2 rounded-full overflow-hidden">
                    <div class="bg-[#10b981] h-full rounded-full transition-all duration-500" style="width: {{ $stats['checkin_percentage'] }}%"></div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan Bersih Organizer -->
        <div class="smooth-card animate-fade-up animate-delay-300 bg-[#003325] text-white p-6 rounded-2xl shadow-lg flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <span class="text-xs font-bold text-[#b9eed7] uppercase tracking-wider">Hasil Penjualan Tiket</span>
                <span class="material-symbols-outlined text-[#6ee7b7] bg-white/10 p-2 rounded-xl text-[20px]">payments</span>
            </div>
            <div class="flex flex-col mt-2">
                <span class="text-2xl font-black text-white">Rp {{ number_format($stats['net_organizer_revenue'], 0, ',', '.') }}</span>
                <span class="text-[11px] text-[#9dd1bc] mt-1">SaaS Fee Terpisah: Rp {{ number_format($stats['total_platform_fees'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Category Distribution Analytics -->
    @if(isset($categories) && count($categories) > 0)
        <div data-reveal class="bg-white rounded-2xl shadow-sm border border-[#cde0d5] p-5 sm:p-6 space-y-4">
            <div class="flex items-center gap-2 pb-3 border-b border-[#cde0d5]/70">
                <span class="material-symbols-outlined text-[#164a3a] text-[20px]">bar_chart</span>
                <h2 class="text-base font-bold text-[#10241c]">Distribusi Peserta per Kategori Event</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($categories as $cat)
                    <div class="smooth-card bg-[#f4f9f6] p-4 rounded-xl border border-[#cde0d5] flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold text-[#164a3a] bg-[#d1fae5] px-2.5 py-0.5 rounded-md uppercase">
                                {{ $cat->nama_kategori }} ({{ $cat->jarak }}K)
                            </span>
                            <h4 class="text-sm font-bold text-[#10241c] mt-2 truncate">{{ $cat->event->nama_event ?? '' }}</h4>
                        </div>
                        <div class="mt-4 flex justify-between items-end">
                            <div>
                                <span class="text-xs text-[#3f5249] block">Peserta Lunas</span>
                                <span class="text-xl font-black text-[#164a3a]">{{ $cat->registrations_count }}</span>
                            </div>
                            <span class="text-xs text-[#3f5249] font-semibold">Kuota {{ $cat->kuota_tersedia }}/{{ $cat->kuota }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recent Registrations Table -->
    <div data-reveal class="bg-white rounded-2xl shadow-sm border border-[#cde0d5] overflow-hidden flex flex-col p-5 sm:p-6 space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-[#cde0d5]/70">
            <h2 class="text-base sm:text-lg font-bold text-[#10241c]">Daftar Peserta Terdaftar di Event Anda</h2>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#ebf5ef] text-[#3f5249] text-xs font-bold uppercase">
                        <th class="py-3 px-4 rounded-l-lg">Kode Pendaftaran</th>
                        <th class="py-3 px-4">Nama Peserta</th>
                        <th class="py-3 px-4">Event</th>
                        <th class="py-3 px-4">Kategori Lomba</th>
                        <th class="py-3 px-4">Total Biaya</th>
                        <th class="py-3 px-4 text-right rounded-r-lg">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($recent_registrations as $reg)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#10241c] whitespace-nowrap">{{ $reg->kode_pendaftaran }}</td>
                            <td class="py-3.5 px-4 font-semibold text-[#10241c] whitespace-nowrap">
                                {{ $reg->participant->nama_lengkap ?? $reg->user->name ?? 'N/A' }}
                            </td>
                            <td class="py-3.5 px-4 font-medium text-[#10241c]">{{ $reg->eventCategory->event->nama_event ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-bold text-[#164a3a] whitespace-nowrap">{{ $reg->eventCategory->nama_kategori ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-bold text-[#003325] whitespace-nowrap">Rp {{ number_format($reg->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $reg->status == 'paid' || $reg->status == 'confirmed' ? 'bg-[#003325] text-white' : ($reg->status == 'expired' ? 'bg-red-100 text-red-800' : 'bg-[#d8ede2] text-[#164a3a]') }}">
                                    {{ strtoupper($reg->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#3f5249]">Belum ada peserta yang mendaftar di event Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-organizer-layout>
