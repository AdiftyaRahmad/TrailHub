<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket - {{ $registration->kode_pendaftaran }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8 font-sans">
    <div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 border-2 border-emerald-800 shadow-2xl text-center space-y-6">
        <div class="border-b-2 border-emerald-800 pb-4">
            <h1 class="text-3xl font-black text-emerald-900 tracking-wider">TRAILHUB E-TICKET</h1>
            <p class="text-sm font-bold text-gray-500 mt-1">Official Event Pass</p>
        </div>

        <div>
            <h2 class="text-2xl font-extrabold text-gray-900">{{ $registration->eventCategory->event->nama_event }}</h2>
            <p class="text-lg font-bold text-emerald-700">Kategori: {{ $registration->eventCategory->nama_kategori }} ({{ $registration->eventCategory->jarak }}K)</p>
        </div>

        <div class="bg-gray-50 p-6 rounded-2xl border inline-block">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ $registration->ticket->qr_token }}" alt="QR Code" class="w-56 h-56 mx-auto">
            <p class="font-mono text-sm font-bold text-gray-800 mt-3">Kode Tiket: {{ $registration->ticket->kode_tiket }}</p>
        </div>

        <div class="text-left bg-emerald-50 p-6 rounded-2xl space-y-2 text-sm border border-emerald-200">
            <p><strong class="text-gray-600">Nama Peserta:</strong> {{ $registration->participant->nama_lengkap }}</p>
            <p><strong class="text-gray-600">No. Identitas:</strong> {{ $registration->participant->no_identitas }}</p>
            <p><strong class="text-gray-600">Tanggal Event:</strong> {{ \Carbon\Carbon::parse($registration->eventCategory->event->tanggal_mulai)->format('d M Y') }}</p>
            <p><strong class="text-gray-600">Lokasi:</strong> {{ $registration->eventCategory->event->lokasi }} - {{ $registration->eventCategory->event->alamat }}</p>
            <p><strong class="text-gray-600">Organizer:</strong> {{ $registration->eventCategory->event->organizer->nama_organizer ?? '-' }}</p>
        </div>

        <p class="text-xs text-gray-400">Tunjukkan E-Ticket dan QR Code ini kepada petugas check-in di lokasi venue pada hari pelaksanaan lomba.</p>

        <div class="no-print pt-4">
            <button onclick="window.print()" class="bg-emerald-800 text-white font-bold px-6 py-2.5 rounded-xl shadow">Cetak / Simpan PDF</button>
        </div>
    </div>
</body>
</html>
