<x-admin-layout>
    <!-- Page Header -->
    <div class="animate-fade-up flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2">
                <div class="w-2.5 h-2.5 rounded-full bg-[#10b981] animate-pulse"></div>
                <span class="text-xs font-bold text-[#164a3a] uppercase tracking-widest">Live System Status</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#10241c] tracking-tight">System Overview</h1>
            <p class="text-sm text-[#3f5249]">Pantau pengguna, event, pendaftaran, dan pendapatan platform secara real-time.</p>
        </div>
    </div>

    <!-- Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <!-- Total Users Card -->
        <div class="smooth-card animate-fade-up bg-white rounded-2xl p-5 shadow-sm border border-[#cde0d5] flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div class="p-2.5 bg-[#ebf5ef] rounded-xl text-[#164a3a] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px]">group</span>
                </div>
                <span class="text-[11px] font-bold text-[#065f46] bg-[#d1fae5] px-2.5 py-0.5 rounded-full">Aktif</span>
            </div>
            <div class="flex flex-col mt-4">
                <span class="text-xs font-semibold text-[#3f5249]">Total Users</span>
                <span class="text-3xl font-black text-[#10241c]">{{ number_format($stats['total_users']) }}</span>
            </div>
        </div>

        <!-- Total Organizers Card -->
        <div class="smooth-card animate-fade-up animate-delay-100 bg-white rounded-2xl p-5 shadow-sm border border-[#cde0d5] flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div class="p-2.5 bg-[#ebf5ef] rounded-xl text-[#164a3a] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px]">corporate_fare</span>
                </div>
                <span class="text-[11px] font-bold text-[#065f46] bg-[#d1fae5] px-2.5 py-0.5 rounded-full">Partner</span>
            </div>
            <div class="flex flex-col mt-4">
                <span class="text-xs font-semibold text-[#3f5249]">Total Organizers</span>
                <span class="text-3xl font-black text-[#10241c]">{{ number_format($stats['total_organizers']) }}</span>
            </div>
        </div>

        <!-- Active Events Card -->
        <div class="smooth-card animate-fade-up animate-delay-100 bg-white rounded-2xl p-5 shadow-sm border border-[#cde0d5] flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div class="p-2.5 bg-[#ebf5ef] rounded-xl text-[#164a3a] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px]">landscape</span>
                </div>
            </div>
            <div class="flex flex-col mt-4">
                <span class="text-xs font-semibold text-[#3f5249]">Active Events</span>
                <span class="text-3xl font-black text-[#10241c]">{{ number_format($stats['total_events']) }}</span>
            </div>
        </div>

        <!-- Registrations Card -->
        <div class="smooth-card animate-fade-up animate-delay-200 bg-white rounded-2xl p-5 shadow-sm border border-[#cde0d5] flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div class="p-2.5 bg-[#ebf5ef] rounded-xl text-[#164a3a] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                </div>
                <span class="text-[11px] font-bold text-[#065f46] bg-[#d1fae5] px-2.5 py-0.5 rounded-full">Tiket</span>
            </div>
            <div class="flex flex-col mt-4">
                <span class="text-xs font-semibold text-[#3f5249]">Total Registrations</span>
                <span class="text-3xl font-black text-[#10241c]">{{ number_format($stats['total_registrations']) }}</span>
            </div>
        </div>

        <!-- System Revenue Card -->
        <div class="smooth-card animate-fade-up animate-delay-300 bg-[#003325] text-white rounded-2xl p-5 shadow-lg flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div class="p-2.5 bg-white/10 rounded-xl flex items-center justify-center">
                    <span class="material-symbols-outlined text-[#6ee7b7] text-[22px]">savings</span>
                </div>
                <span class="text-[10px] font-bold uppercase bg-[#b9eed7] text-[#003325] px-2.5 py-0.5 rounded-full">SaaS Fee</span>
            </div>
            <div class="flex flex-col mt-3">
                <span class="text-xs font-semibold text-[#b9eed7] uppercase tracking-wider">Komisi Platform</span>
                <span class="text-2xl font-black text-white">Rp {{ number_format($stats['platform_commission'], 0, ',', '.') }}</span>
                <span class="text-[11px] text-[#9dd1bc] mt-1">Total Gross: Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Recent Transactions Table -->
    <div data-reveal class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-[#cde0d5]/70">
            <h3 class="text-base sm:text-lg font-bold text-[#10241c]">Recent Registrations & Transactions</h3>
            <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-[#164a3a] hover:text-[#059669] flex items-center gap-1 transition-colors">
                <span>View All</span>
                <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#ebf5ef] text-xs font-bold text-[#3f5249] uppercase">
                        <th class="py-3 px-3 rounded-l-lg">Tx Kode</th>
                        <th class="py-3 px-3">User</th>
                        <th class="py-3 px-3">Event Trail Run</th>
                        <th class="py-3 px-3">Total Biaya</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3 text-right rounded-r-lg">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cde0d5]/50">
                    @forelse($recent_registrations as $reg)
                        <tr class="hover:bg-[#f4f9f6] transition-colors">
                            <td class="py-3.5 px-3 font-mono font-bold text-[#10241c] whitespace-nowrap">{{ $reg->kode_pendaftaran }}</td>
                            <td class="py-3.5 px-3 font-semibold text-[#10241c] whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-[#d8ede2] text-[#164a3a] flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($reg->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span>{{ $reg->user->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-[#10241c] font-semibold">{{ $reg->eventCategory->event->nama_event ?? '-' }}</td>
                            <td class="py-3.5 px-3 font-bold text-[#164a3a] whitespace-nowrap">Rp {{ number_format($reg->total_harga, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-3 text-xs text-[#3f5249] whitespace-nowrap">{{ $reg->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $reg->status == 'paid' || $reg->status == 'confirmed' ? 'bg-[#003325] text-white' : ($reg->status == 'expired' ? 'bg-red-100 text-red-800' : 'bg-[#d8ede2] text-[#164a3a]') }}">
                                    {{ strtoupper($reg->status == 'pending' ? 'PENDING' : $reg->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#3f5249]">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
