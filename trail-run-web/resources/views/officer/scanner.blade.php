<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#151c27] leading-tight">
            {{ __('Petugas Check-in Scanner') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-[#f9f9ff] min-h-[calc(100vh-80px)] flex flex-col items-center justify-center px-4">
        <div class="flex flex-col gap-2 items-center text-center max-w-2xl w-full mb-8">
            <h1 class="text-4xl font-bold text-[#164a3a]">Check-in Peserta</h1>
            <p class="text-base text-[#404944] max-w-lg">
                Arahkan kamera ke QR Code peserta untuk memverifikasi tiket dan melakukan check-in.
            </p>
        </div>

        <!-- Scanner Card Container matching Stitch 10-qr-checkin.html -->
        <div class="relative w-full max-w-md aspect-square rounded-3xl overflow-hidden shadow-2xl bg-[#003325] group">
            <div id="reader" class="w-full h-full"></div>
            
            <!-- Scanner Reticle Overlay UI -->
            <div class="absolute inset-0 z-10 p-4 flex flex-col justify-between pointer-events-none">
                <div class="flex justify-between w-full">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-white">flash_on</span>
                    </div>
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-white">cameraswitch</span>
                    </div>
                </div>

                <!-- Target Reticle -->
                <div class="relative w-3/4 aspect-square mx-auto my-auto pointer-events-none">
                    <div class="absolute top-0 left-0 w-8 h-8 bg-transparent" style="border-top: 4px solid #b9eed7; border-left: 4px solid #b9eed7; border-top-left-radius: 12px;"></div>
                    <div class="absolute top-0 right-0 w-8 h-8 bg-transparent" style="border-top: 4px solid #b9eed7; border-right: 4px solid #b9eed7; border-top-right-radius: 12px;"></div>
                    <div class="absolute bottom-0 left-0 w-8 h-8 bg-transparent" style="border-bottom: 4px solid #b9eed7; border-left: 4px solid #b9eed7; border-bottom-left-radius: 12px;"></div>
                    <div class="absolute bottom-0 right-0 w-8 h-8 bg-transparent" style="border-bottom: 4px solid #b9eed7; border-right: 4px solid #b9eed7; border-bottom-right-radius: 12px;"></div>
                    <!-- Animated Scan Line -->
                    <div class="absolute left-0 right-0 h-0.5 bg-[#b9eed7] shadow-[0_0_10px_#b9eed7] top-1/2 -translate-y-1/2 animate-[scan_2s_ease-in-out_infinite_alternate]"></div>
                </div>

                <div class="w-full text-center pb-2">
                    <span class="text-xs font-medium text-white bg-[#151c27]/60 backdrop-blur-sm px-4 py-1.5 rounded-full">Scanning Kamera Ready...</span>
                </div>
            </div>
        </div>

        <!-- Manual Token Input Fallback -->
        <div class="w-full max-w-md mt-6">
            <form id="scanForm" class="flex gap-2">
                @csrf
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[#404944]">qr_code_scanner</span>
                    <input type="text" id="qrInput" name="qr_token" placeholder="Masukkan QR Token / Kode Tiket..." class="w-full pl-11 pr-4 py-3 rounded-xl border border-[#c0c9c3] bg-white text-sm font-mono focus:border-[#164a3a] focus:ring-2 focus:ring-[#9dd1bc]" required>
                </div>
                <button type="submit" class="bg-[#164a3a] hover:bg-[#003325] text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-md transition-all">
                    Verifikasi
                </button>
            </form>
        </div>

        <!-- Dynamic Result Container matching Stitch card -->
        <div id="resultContainer" class="w-full max-w-md mt-6 hidden transition-all">
            <div class="bg-white rounded-2xl p-6 shadow-xl relative overflow-hidden border border-[#dae5e0]">
                <div id="statusBadge" class="flex items-center gap-3 p-3 rounded-xl mb-4 font-semibold text-base"></div>

                <div id="ticketDetails" class="hidden flex-col gap-3">
                    <div>
                        <span class="text-[11px] font-semibold text-[#404944] uppercase tracking-widest block mb-1">Participant</span>
                        <span id="resNama" class="text-2xl font-bold text-[#151c27]"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-2">
                        <div>
                            <span class="text-[11px] font-semibold text-[#404944] uppercase tracking-widest block mb-1">Event</span>
                            <span id="resEvent" class="text-sm font-medium text-[#151c27]"></span>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold text-[#404944] uppercase tracking-widest block mb-1">Category</span>
                            <span id="resKategori" class="text-sm font-semibold text-[#164a3a]"></span>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="text-[11px] font-semibold text-[#404944] uppercase tracking-widest block mb-1">Ticket ID</span>
                        <span id="resKode" class="text-sm font-mono bg-[#f0f3ff] px-3 py-1.5 rounded-md text-[#151c27]"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
      @keyframes scan {
        0% { top: 10%; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 90%; opacity: 0; }
      }
    </style>

    <!-- HTML5 QR Code Library -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('scanForm');
            const qrInput = document.getElementById('qrInput');
            const resultContainer = document.getElementById('resultContainer');
            const statusBadge = document.getElementById('statusBadge');
            const ticketDetails = document.getElementById('ticketDetails');

            function handleScanResult(qrToken) {
                fetch('{{ route("officer.process-scan") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ qr_token: qrToken })
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(res => {
                    resultContainer.classList.remove('hidden');
                    const data = res.body;

                    if (res.status === 200) {
                        statusBadge.className = 'flex items-center gap-3 p-3 rounded-xl mb-4 font-semibold text-base bg-[#b9eed7]/50 text-[#002117] border border-[#9dd1bc]';
                        statusBadge.innerHTML = '<span class="material-symbols-outlined text-[#164a3a]">check_circle</span> <span>' + data.message + '</span>';
                        showDetails(data.ticket);
                    } else if (res.status === 400 && data.status === 'already_used') {
                        statusBadge.className = 'flex items-center gap-3 p-3 rounded-xl mb-4 font-semibold text-base bg-[#ffdbc8] text-[#321200] border border-[#ffb68b]';
                        statusBadge.innerHTML = '<span class="material-symbols-outlined text-[#F47B20]">warning</span> <span>' + data.message + '</span>';
                        showDetails(data.ticket);
                    } else {
                        statusBadge.className = 'flex items-center gap-3 p-3 rounded-xl mb-4 font-semibold text-base bg-[#ffdad6] text-[#93000a] border border-[#ba1a1a]';
                        statusBadge.innerHTML = '<span class="material-symbols-outlined text-[#ba1a1a]">cancel</span> <span>' + (data.message || 'TIKET TIDAK VALID') + '</span>';
                        ticketDetails.classList.add('hidden');
                    }
                })
                .catch(err => {
                    resultContainer.classList.remove('hidden');
                    statusBadge.className = 'flex items-center gap-3 p-3 rounded-xl mb-4 font-semibold text-base bg-[#ffdad6] text-[#93000a] border border-[#ba1a1a]';
                    statusBadge.innerHTML = '<span class="material-symbols-outlined text-[#ba1a1a]">error</span> <span>TERJADI KESALAHAN KONEKSI</span>';
                    ticketDetails.classList.add('hidden');
                });
            }

            function showDetails(ticket) {
                if (!ticket) return;
                document.getElementById('resNama').innerText = ticket.nama_peserta;
                document.getElementById('resEvent').innerText = ticket.nama_event;
                document.getElementById('resKategori').innerText = ticket.kategori;
                document.getElementById('resKode').innerText = ticket.kode_tiket;
                ticketDetails.classList.remove('hidden');
                ticketDetails.classList.add('flex');
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const token = qrInput.value.trim();
                if (token) {
                    handleScanResult(token);
                }
            });

            try {
                const html5LtCode = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 200 });
                html5LtCode.render((decodedText, decodedResult) => {
                    qrInput.value = decodedText;
                    handleScanResult(decodedText);
                });
            } catch(e) {
                console.log("Kamera tidak aktif atau dilarang di browser ini.", e);
            }
        });
    </script>
</x-app-layout>
