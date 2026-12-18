<x-app-layout>
    <div class="w-full pt-6 pb-16">
        <div class="max-w-4xl mx-auto px-4 md:px-8">
            
            <!-- Stepper -->
            <div class="mb-12 relative">
                <!-- Connecting Line -->
                <div class="absolute top-1/2 left-0 w-full h-[2px] bg-[#e7eefe] -translate-y-1/2 z-0"></div>
                <div class="absolute top-1/2 left-0 w-3/4 h-[2px] bg-[#164a3a] -translate-y-1/2 z-0 transition-all duration-500 ease-in-out"></div>
                <div class="relative z-10 flex justify-between items-center w-full">
                    <!-- Step 1: Completed -->
                    <div class="flex flex-col items-center gap-2 relative">
                        <div class="w-10 h-10 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-sm shadow-md transition-transform hover:scale-110">
                            ✓
                        </div>
                        <span class="text-xs font-semibold text-[#151c27] absolute -bottom-7 whitespace-nowrap">Data Peserta</span>
                    </div>
                    <!-- Step 2: Completed -->
                    <div class="flex flex-col items-center gap-2 relative">
                        <div class="w-10 h-10 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-sm shadow-md transition-transform hover:scale-110">
                            ✓
                        </div>
                        <span class="text-xs font-semibold text-[#151c27] absolute -bottom-7 whitespace-nowrap">Kontak Darurat</span>
                    </div>
                    <!-- Step 3: Completed -->
                    <div class="flex flex-col items-center gap-2 relative">
                        <div class="w-10 h-10 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-sm shadow-md transition-transform hover:scale-110">
                            ✓
                        </div>
                        <span class="text-xs font-semibold text-[#151c27] absolute -bottom-7 whitespace-nowrap">Review</span>
                    </div>
                    <!-- Step 4: Active (Pembayaran) -->
                    <div class="flex flex-col items-center gap-2 relative">
                        <div class="w-10 h-10 rounded-full bg-[#164a3a] text-white flex items-center justify-center font-bold text-sm shadow-md transition-transform hover:scale-110 ring-4 ring-[#b9eed7]">
                            4
                        </div>
                        <span class="text-xs font-bold text-[#164a3a] absolute -bottom-7 whitespace-nowrap">Pembayaran</span>
                    </div>
                </div>
            </div>

            <!-- Main Form / Review Card -->
            <div class="bg-white rounded-xl shadow-[0px_4px_20px_rgba(13,43,36,0.05)] p-6 md:p-10 relative overflow-hidden mb-8 border border-gray-100">
                <!-- Decorative subtle accent -->
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#164a3a] via-[#b9eed7] to-[#ffffff]"></div>

                <div class="mb-8 flex items-start justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#164a3a]">Checkout & Review</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#151c27] mt-1 tracking-tight">Review & Confirmation</h2>
                        <p class="text-sm text-[#404944] mt-1">Please review your registration details and event category summary before proceeding to payment.</p>
                    </div>
                    <span class="material-symbols-outlined text-[#9dd1bc] text-[44px] opacity-70 hidden sm:block">receipt_long</span>
                </div>

                <!-- Payment Deadline Alert Banner -->
                @if($registration->payment_deadline)
                    <div class="mb-6 bg-[#ebf5ef] border border-[#9dd1bc] text-[#10241c] rounded-xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[#164a3a] text-[24px]">timer</span>
                            <div>
                                <h4 class="font-bold text-xs uppercase tracking-wider text-[#164a3a]">Batas Waktu Pembayaran (1 Jam)</h4>
                                <p class="text-xs text-[#3f5249] font-medium">Selesaikan pembayaran sebelum waktu habis atau pendaftaran akan batal otomatis.</p>
                            </div>
                        </div>
                        <div id="payment-countdown" class="font-mono text-sm font-black bg-[#d1fae5] text-[#065f46] px-3 py-1.5 rounded-lg border border-[#6ee7b7] shrink-0">
                            Loading...
                        </div>
                    </div>
                @endif

                <!-- Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Left: Event & Participant Summary -->
                    <div class="lg:col-span-7 space-y-6">
                        <!-- Event Info Box -->
                        <div class="bg-[#ebf5ef] rounded-xl p-5 border border-[#cde0d5] flex flex-col sm:flex-row gap-4 items-center">
                            <img class="w-full sm:w-28 h-24 object-cover rounded-lg shadow-sm" 
                                 src="{{ optional($registration->eventCategory->event)->banner_url ?? asset('images/rinjani.jpg') }}" 
                                 alt="{{ $registration->eventCategory->event->nama_event }}">
                            <div class="flex-1 text-center sm:text-left">
                                <span class="bg-[#d8ede2] text-[#10241c] font-bold text-xs px-3 py-1 rounded-full inline-block mb-1">
                                    {{ $registration->eventCategory->nama_kategori }} - {{ $registration->eventCategory->jarak }}K
                                </span>
                                <h3 class="font-bold text-base text-[#151c27]">{{ $registration->eventCategory->event->nama_event }}</h3>
                                <p class="text-xs text-[#404944] mt-1 flex items-center justify-center sm:justify-start gap-1">
                                    <span class="material-symbols-outlined text-[14px]">calendar_today</span>
                                    {{ \Carbon\Carbon::parse($registration->eventCategory->event->tanggal_mulai)->format('d M Y') }}
                                    • 
                                    <span class="material-symbols-outlined text-[14px]">location_on</span>
                                    {{ $registration->eventCategory->event->lokasi }}
                                </p>
                            </div>
                        </div>

                        <!-- Participant Details -->
                        <div class="space-y-4 pt-2">
                            <div class="flex justify-between items-center border-b border-[#c0c9c3]/30 pb-2">
                                <h4 class="font-semibold text-base text-[#151c27] flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[#164a3a] text-[20px]">badge</span>
                                    Participant Details
                                </h4>
                                <span class="text-xs font-mono font-bold text-[#164a3a] bg-[#b9eed7]/30 px-2 py-1 rounded">
                                    {{ $registration->kode_pendaftaran }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                <div class="bg-[#f9f9ff] p-3 rounded-lg border border-[#c0c9c3]/20">
                                    <span class="text-xs text-[#56615d] block">Full Name</span>
                                    <span class="font-semibold text-[#151c27]">{{ $registration->participant->nama_lengkap }}</span>
                                </div>
                                <div class="bg-[#f9f9ff] p-3 rounded-lg border border-[#c0c9c3]/20">
                                    <span class="text-xs text-[#56615d] block">Identity No. (NIK/Passport)</span>
                                    <span class="font-semibold text-[#151c27]">{{ $registration->participant->no_identitas }}</span>
                                </div>
                                <div class="bg-[#f9f9ff] p-3 rounded-lg border border-[#c0c9c3]/20">
                                    <span class="text-xs text-[#56615d] block">WhatsApp / Phone</span>
                                    <span class="font-semibold text-[#151c27]">{{ $registration->participant->no_hp }}</span>
                                </div>
                                <div class="bg-[#f9f9ff] p-3 rounded-lg border border-[#c0c9c3]/20">
                                    <span class="text-xs text-[#56615d] block">Jersey Size</span>
                                    <span class="font-bold text-[#164a3a]">{{ strtoupper($registration->participant->ukuran_jersey ?? 'M') }}</span>
                                </div>
                                <div class="sm:col-span-2 bg-[#f9f9ff] p-3 rounded-lg border border-[#c0c9c3]/20">
                                    <span class="text-xs text-[#56615d] block">Emergency Contact</span>
                                    <span class="font-semibold text-[#151c27]">
                                        {{ $registration->emergencyContact->nama ?? '-' }} ({{ $registration->emergencyContact->no_hp ?? '-' }}) - {{ $registration->emergencyContact->hubungan ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-3 bg-[#e7eefe] rounded-lg text-xs text-[#404944] flex items-center gap-2">
                                <span class="material-symbols-outlined text-[#164a3a] text-[18px]">info</span>
                                <span>Pastikan seluruh data pendaftaran sudah sesuai sebelum melanjutkan ke proses pembayaran.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Order Summary & Action -->
                    <div class="lg:col-span-5 flex flex-col justify-between bg-[#f9f9ff] p-6 rounded-xl border border-[#c0c9c3]/30">
                        <div>
                            <h4 class="font-semibold text-lg text-[#151c27] border-b border-[#c0c9c3]/30 pb-3 mb-4">
                                Order Summary
                            </h4>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between items-center text-[#404944]">
                                    <span>Registration Fee</span>
                                    <span class="font-semibold text-[#151c27]">Rp {{ number_format($registration->biaya_tiket > 0 ? $registration->biaya_tiket : $registration->eventCategory->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center text-[#404944]">
                                    <span>Category</span>
                                    <span class="font-semibold text-[#151c27]">{{ $registration->eventCategory->nama_kategori }}</span>
                                </div>
                                <div class="flex justify-between items-center text-[#404944]">
                                    <span>Platform Service Fee</span>
                                    <span class="font-bold text-[#164a3a]">Rp {{ number_format($registration->biaya_layanan > 0 ? $registration->biaya_layanan : 10000, 0, ',', '.') }}</span>
                                </div>

                                <div class="border-t border-dashed border-[#c0c9c3] pt-4 mt-4">
                                    <div class="flex justify-between items-baseline">
                                        <span class="font-bold text-[#151c27] text-base">Total Amount</span>
                                        <span class="font-extrabold text-2xl text-[#164a3a]">
                                            Rp {{ number_format($registration->total_harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-[#56615d] block text-right mt-1">Includes all applicable taxes</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-[#c0c9c3]/20 space-y-3">
                            @if(isset($snapToken) && $snapToken)
                                <button type="button" id="pay-button" class="w-full bg-[#164a3a] text-white font-extrabold text-sm py-3.5 px-6 rounded-full hover:shadow-lg hover:bg-[#003325] active:scale-[0.98] transition-all flex items-center justify-center gap-2 group cursor-pointer shadow-md">
                                    <span class="material-symbols-outlined text-[20px]">credit_card</span>
                                    <span>Bayar via Midtrans Sandbox</span>
                                </button>
                            @else
                                <div class="p-4 bg-[#ebf5ef] border border-[#9dd1bc] text-[#10241c] rounded-xl text-xs font-medium space-y-1">
                                    <div class="flex items-center gap-2 font-bold text-[#164a3a] text-sm">
                                        <span class="material-symbols-outlined text-[18px]">warning</span>
                                        <span>Midtrans Sandbox Belum Aktif</span>
                                    </div>
                                    <p>Gagal memuat token Midtrans Snap. Pastikan <code>MIDTRANS_SERVER_KEY</code> dan <code>MIDTRANS_CLIENT_KEY</code> pada file <code>.env</code> terisi dengan benar dari Midtrans Sandbox Console.</p>
                                </div>
                            @endif

                            <!-- Bayar Nanti Option -->
                            <a href="{{ route('dashboard') }}" class="w-full bg-white border-2 border-[#164a3a] text-[#164a3a] font-bold text-sm py-3 px-6 rounded-full hover:bg-[#f0f3ff] transition-all flex items-center justify-center gap-2 text-center shadow-xs">
                                <span class="material-symbols-outlined text-[18px]">schedule</span>
                                <span>Bayar Nanti (Pay Later)</span>
                            </a>
                            
                            <a href="{{ route('events.show', $registration->eventCategory->event) }}" class="w-full text-center text-xs font-semibold text-[#56615d] hover:text-[#164a3a] transition-colors py-2 flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                                Cancel & Return to Event
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @if($registration->payment_deadline)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const deadlineTime = new Date("{{ $registration->payment_deadline->toIso8601String() }}").getTime();
                const timerElement = document.getElementById('payment-countdown');

                function updateCountdown() {
                    if (!timerElement) return;
                    const now = new Date().getTime();
                    const distance = deadlineTime - now;

                    if (distance < 0) {
                        timerElement.innerHTML = "WAKTU HABIS (EXPIRED)";
                        timerElement.classList.replace('bg-[#d1fae5]', 'bg-red-200');
                        timerElement.classList.replace('text-[#065f46]', 'text-red-900');
                        return;
                    }

                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    timerElement.innerHTML = `${minutes}m ${seconds < 10 ? '0' : ''}${seconds}s tersisa`;
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            });
        </script>
    @endif

    @if(isset($snapToken) && $snapToken)
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                if (payButton) {
                    payButton.addEventListener('click', function () {
                        snap.pay("{{ $snapToken }}", {
                            onSuccess: function (result) {
                                fetch("{{ route('checkout.finish', $registration->kode_pendaftaran) }}", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json",
                                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                    },
                                    body: JSON.stringify(result)
                                }).finally(function() {
                                    window.location.href = "{{ route('tickets.show', $registration->kode_pendaftaran) }}";
                                });
                            },
                            onPending: function (result) {
                                fetch("{{ route('checkout.finish', $registration->kode_pendaftaran) }}", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json",
                                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                    },
                                    body: JSON.stringify(result)
                                }).finally(function() {
                                    window.location.href = "{{ route('dashboard') }}?status=pending";
                                });
                            },
                            onError: function (result) {
                                alert("Pembayaran Midtrans gagal atau dibatalkan.");
                            },
                            onClose: function () {
                                window.location.href = "{{ route('dashboard') }}";
                            }
                        });
                    });
                }
            });
        </script>
    @endif
</x-app-layout>

