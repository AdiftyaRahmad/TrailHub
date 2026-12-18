<x-app-layout>
    <div class="py-8 bg-[#f4f9f6] min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Header Card -->
            <div class="animate-fade-up bg-[#003325] text-white rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
                <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-white/10 text-[#6ee7b7] text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                            <span class="w-2 h-2 rounded-full bg-[#10b981] animate-pulse"></span>
                            Role Petugas Check-in
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Portal Petugas Mobile</h1>
                        <p class="text-sm text-[#b9eed7]/90 mt-1">
                            Halo, <strong>{{ auth()->user()->name }}</strong> • Terdaftar di Organizer:
                            <strong class="text-white">{{ $officer->organizer->nama_organizer ?? 'Belum Terhubung' }}</strong>
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl px-5 py-3 text-left sm:text-right shrink-0">
                        <span class="text-[11px] font-semibold text-[#b9eed7] uppercase block">Total Scan Anda</span>
                        <span class="text-3xl font-black text-white">{{ number_format($totalScans) }}</span>
                    </div>
                </div>
            </div>

            <!-- Mobile App Instructions -->
            <div class="animate-fade-up animate-delay-100 bg-white rounded-2xl p-6 shadow-sm border border-[#cde0d5] flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#ebf5ef] text-[#164a3a] flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[26px]">qr_code_scanner</span>
                    </div>
                    <div>
                        <h2 class="font-bold text-base text-[#10241c]">Gunakan Aplikasi Mobile TRAILHUB Scanner</h2>
                        <p class="text-xs text-[#3f5249] mt-1 leading-relaxed">
                            Pemindaian QR E-Ticket peserta dilakukan melalui aplikasi mobile Flutter menggunakan email <strong>{{ auth()->user()->email }}</strong>.
                            Pastikan Anda memindai tiket milik event dari organizer yang menaungi akun Anda.
                        </p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-[#d1fae5] text-[#065f46] text-xs font-bold px-3.5 py-2 rounded-full shrink-0">
                    <span class="material-symbols-outlined text-[16px]">verified</span>
                    Siap Scan di Mobile
                </span>
            </div>

            <!-- Recent Check-ins Table -->
            <div class="animate-fade-up animate-delay-200 bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-[#cde0d5] space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[#cde0d5]/70">
                    <h3 class="font-bold text-base text-[#10241c]">Riwayat Check-in Terbaru</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#ebf5ef] text-[#3f5249] uppercase text-xs font-bold">
                            <tr>
                                <th class="p-3 rounded-l-lg">Kode Tiket</th>
                                <th class="p-3">Nama Peserta</th>
                                <th class="p-3">Event & Kategori</th>
                                <th class="p-3">Waktu Scan</th>
                                <th class="p-3 rounded-r-lg text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#cde0d5]/50">
                            @forelse($recentCheckIns as $checkIn)
                                <tr class="hover:bg-[#f4f9f6] transition-colors">
                                    <td class="p-3 font-mono font-bold text-[#10241c] whitespace-nowrap">{{ $checkIn->ticket->kode_tiket ?? '-' }}</td>
                                    <td class="p-3 font-semibold text-[#10241c]">{{ $checkIn->ticket->registration->participant->nama_lengkap ?? '-' }}</td>
                                    <td class="p-3 text-[#3f5249]">
                                        {{ $checkIn->ticket->registration->eventCategory->event->nama_event ?? '-' }}
                                        <span class="text-xs font-bold text-[#164a3a]">({{ $checkIn->ticket->registration->eventCategory->nama_kategori ?? '-' }})</span>
                                    </td>
                                    <td class="p-3 text-xs text-[#3f5249] whitespace-nowrap">{{ \Carbon\Carbon::parse($checkIn->waktu_scan)->format('d M Y H:i') }}</td>
                                    <td class="p-3 text-right whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-full bg-[#059669] text-white text-xs font-bold uppercase">
                                            CHECKED-IN
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-[#3f5249]">Belum ada tiket yang Anda scan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
