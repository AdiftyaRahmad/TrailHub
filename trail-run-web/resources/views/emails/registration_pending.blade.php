<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pendaftaran Event TRAILHUB</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
            color: #151c27;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e1e8e5;
        }
        .header {
            background-color: #003325;
            padding: 32px 24px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: 1px;
            color: #6ee7b7;
        }
        .header p {
            margin: 6px 0 0 0;
            font-size: 13px;
            color: #b9eed7;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
        }
        .content {
            padding: 32px 24px;
        }
        .alert-box {
            background-color: #ebf5ef;
            border: 1px solid #9dd1bc;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }
        .alert-title {
            font-size: 14px;
            font-weight: 800;
            color: #164a3a;
            margin-bottom: 4px;
        }
        .alert-text {
            font-size: 12px;
            color: #404944;
            margin: 0;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .details-table td {
            padding: 10px 0;
            border-bottom: 1px solid #edf2f0;
            font-size: 14px;
        }
        .details-table td.label {
            color: #56615d;
            font-weight: 600;
            width: 40%;
        }
        .details-table td.value {
            color: #151c27;
            font-weight: 700;
            text-align: right;
        }
        .cta-button {
            display: block;
            width: 100%;
            background-color: #059669;
            color: #ffffff !important;
            text-align: center;
            padding: 14px 0;
            border-radius: 50px;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
            margin-top: 24px;
        }
        .footer {
            background-color: #ebf5ef;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #3f5249;
            border-top: 1px solid #cde0d5;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>TRAILHUB</h1>
            <p>Pendaftaran Berhasil Dibuat</p>
        </div>

        <!-- Content -->
        <div class="content">
            <h2 style="font-size: 20px; font-weight: 800; margin-top: 0; color: #151c27;">Halo, {{ $registration->participant->nama_lengkap ?? $registration->user->name }}!</h2>
            <p style="font-size: 14px; color: #404944; line-height: 1.5; margin-bottom: 20px;">
                Pendaftaran Anda untuk event <strong>{{ $registration->eventCategory->event->nama_event ?? 'Trail Run' }}</strong> telah berhasil dicatat oleh sistem.
            </p>

            <div class="alert-box">
                <div class="alert-title">⏰ Batas Waktu Pembayaran (1 Jam)</div>
                <p class="alert-text">
                    Selesaikan pembayaran sebelum batas waktu habis agar reservasi kuota tiket Anda tidak dibatalkan secara otomatis oleh sistem.
                </p>
            </div>

            <!-- Details -->
            <table class="details-table">
                <tr>
                    <td class="label">Kode Pendaftaran</td>
                    <td class="value" style="font-family: monospace; color: #164a3a;">{{ $registration->kode_pendaftaran }}</td>
                </tr>
                <tr>
                    <td class="label">Nama Peserta</td>
                    <td class="value">{{ $registration->participant->nama_lengkap ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kategori Event</td>
                    <td class="value">{{ $registration->eventCategory->nama_kategori }} ({{ $registration->eventCategory->jarak }}K)</td>
                </tr>
                <tr>
                    <td class="label">Total Pembayaran</td>
                    <td class="value" style="color: #164a3a; font-size: 16px;">Rp {{ number_format($registration->total_harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="label">Status Pendaftaran</td>
                    <td class="value" style="color: #059669;">MENUNGGU PEMBAYARAN (PENDING)</td>
                </tr>
            </table>

            <a href="{{ route('checkout.show', $registration->kode_pendaftaran) }}" class="cta-button">
                Lanjut ke Halaman Pembayaran (Checkout)
            </a>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0;">Email ini dikirimkan secara otomatis oleh sistem <strong>TRAILHUB Platform</strong>.</p>
            <p style="margin: 4px 0 0 0;">&copy; {{ date('Y') }} TRAILHUB. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
