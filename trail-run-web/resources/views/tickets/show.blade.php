<x-app-layout>
    <div class="flex flex-col w-full px-6 md:px-12 py-12 gap-8 items-center min-h-screen bg-[#f4f9f6] relative overflow-hidden">
        <!-- Decorative radial background glows -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-[#b9eed7]/35 via-[#f4f9f6] to-[#f4f9f6] pointer-events-none opacity-60"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-[#d8ede2]/30 via-[#f4f9f6] to-[#f4f9f6] pointer-events-none opacity-60"></div>

        <div class="relative w-full max-w-[600px] flex flex-col gap-6 z-10">
            <div class="flex justify-between items-end w-full mb-2">
                <div>
                    <h1 class="text-3xl font-black text-[#151c27]">Your E-Ticket</h1>
                    <p class="text-sm text-[#404944] mt-1">Present this code at race pack collection.</p>
                </div>
                <a href="{{ route('tickets.download', $registration->kode_pendaftaran) }}" target="_blank" class="inline-flex items-center gap-2 bg-[#164a3a] hover:bg-[#003325] text-white px-5 py-2.5 rounded-full text-xs font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    <span>Download PDF / Print</span>
                </a>
            </div>

            <!-- E-Ticket Card matching Stitch 09-eticket.html -->
            <div class="w-full bg-white rounded-2xl shadow-2xl overflow-hidden relative border border-gray-100">
                <div class="absolute inset-0 bg-gradient-to-br from-[#003325]/5 to-transparent pointer-events-none"></div>
                
                <div class="p-8 flex justify-between items-start border-b">
                    <div class="flex flex-col">
                        <span class="text-2xl font-black text-[#164a3a] tracking-tight">TRAILHUB</span>
                        <span class="text-xs font-semibold text-[#404944] tracking-widest uppercase mt-1">Official Entry Pass</span>
                    </div>
                    @if(optional($registration->ticket)->status === 'checked_in')
                        <div class="bg-[#003325] text-[#b9eed7] border border-[#b9eed7]/40 px-4 py-1.5 rounded-full text-xs font-black flex items-center gap-1.5 shadow-md">
                            <span class="material-symbols-outlined text-[16px]">verified</span>
                            <span>✓ CHECKED-IN (SUDAH SCAN)</span>
                        </div>
                    @else
                        <div class="bg-[#164a3a] text-white px-4 py-1.5 rounded-full text-xs font-bold flex items-center gap-1 shadow-md">
                            <span>✓ PAID / ACTIVE</span>
                        </div>
                    @endif
                </div>

                <div class="p-8 relative">
                    <h2 class="text-3xl font-black text-[#151c27] mb-4">
                        {{ $registration->eventCategory->event->nama_event }}
                    </h2>

                    <div class="grid grid-cols-2 gap-y-6 gap-x-4 mt-6">
                        <div class="flex flex-col">
                            <span class="text-[11px] font-bold text-[#404944] uppercase tracking-widest">Participant</span>
                            <span class="text-lg font-bold text-[#151c27]">{{ $registration->participant->nama_lengkap }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[11px] font-bold text-[#404944] uppercase tracking-widest">Category</span>
                            <span class="text-lg font-bold text-[#151c27]">{{ $registration->eventCategory->nama_kategori }} ({{ $registration->eventCategory->jarak }}K)</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[11px] font-bold text-[#404944] uppercase tracking-widest">Date & Time</span>
                            <span class="text-sm font-semibold text-[#151c27]">{{ \Carbon\Carbon::parse($registration->eventCategory->event->tanggal_mulai)->format('d M Y') }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[11px] font-bold text-[#404944] uppercase tracking-widest">Jersey Size</span>
                            <span class="text-sm font-bold text-[#164a3a]">Ukuran {{ $registration->participant->ukuran_jersey ?? 'M' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Perforated Divider from Stitch -->
                <div class="relative w-full h-8 flex items-center justify-between px-[-8px]">
                    <div class="w-8 h-8 rounded-full bg-[#f9f9ff] absolute -left-4 shadow-inner"></div>
                    <div class="w-full h-[2px] border-t-2 border-dashed border-gray-300 mx-4 opacity-50"></div>
                    <div class="w-8 h-8 rounded-full bg-[#f9f9ff] absolute -right-4 shadow-inner"></div>
                </div>

                <!-- QR Code Box Section -->
                <div class="p-8 flex flex-col items-center bg-[#ebf5ef]/50">
                    @if(optional($registration->ticket)->status === 'checked_in')
                        <div class="mb-4 bg-[#003325] text-white px-6 py-2.5 rounded-xl border border-[#b9eed7]/50 shadow-md flex items-center gap-2 text-xs font-black uppercase tracking-wider">
                            <span class="material-symbols-outlined text-emerald-400 text-[20px]">check_circle</span>
                            <span>TIKET TELAH BERHASIL DI-SCAN OLEH PETUGAS</span>
                        </div>
                    @endif

                    <div class="w-60 h-60 bg-white rounded-xl shadow-md p-4 relative mb-6 border border-gray-200">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ $registration->ticket->qr_token }}" alt="QR Code Tiket" class="w-full h-full object-contain {{ optional($registration->ticket)->status === 'checked_in' ? 'opacity-40 grayscale' : '' }}">
                        <div class="absolute top-0 left-0 w-6 h-6 border-t-2 border-l-2 border-[#164a3a] rounded-tl-lg"></div>
                        <div class="absolute top-0 right-0 w-6 h-6 border-t-2 border-r-2 border-[#164a3a] rounded-tr-lg"></div>
                        <div class="absolute bottom-0 left-0 w-6 h-6 border-b-2 border-l-2 border-[#164a3a] rounded-bl-lg"></div>
                        <div class="absolute bottom-0 right-0 w-6 h-6 border-b-2 border-r-2 border-[#164a3a] rounded-br-lg"></div>
                    </div>
                    <div class="text-center">
                        <span class="text-[11px] font-bold text-[#404944] uppercase tracking-[0.2em] block mb-1">Ticket ID</span>
                        <span class="text-xl font-black font-mono tracking-wider text-[#151c27]">{{ $registration->ticket->kode_tiket }}</span>
                        @if(optional($registration->ticket)->status === 'checked_in')
                            <span class="inline-block mt-2 bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full border border-emerald-300">
                                STATUS: CHECKED-IN (SUDAH DIPAKAI)
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-[#404944] text-center mt-4 max-w-sm">
                        Please bring a valid photo ID matching the participant name for verification.
                    </p>
                </div>

                <div class="h-2 w-full bg-[#164a3a]"></div>
            </div>

            <div class="w-full bg-white rounded-xl p-4 flex items-start gap-3 shadow-sm border border-gray-200">
                <span class="text-sm">ℹ️</span>
                <p class="text-xs text-[#404944]">Race pack collection opens 1 day before the event. Ensure you have your mandatory gear ready for inspection.</p>
            </div>
        </div>
    </div>
</x-app-layout>
