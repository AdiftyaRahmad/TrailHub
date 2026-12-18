<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket Resmi TRAILHUB</title>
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
        .ticket-box {
            background-color: #f9f9ff;
            border: 2px dashed #9dd1bc;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            margin-bottom: 24px;
        }
        .ticket-code {
            font-family: monospace;
            font-size: 20px;
            font-weight: bold;
            color: #164a3a;
            letter-spacing: 2px;
            margin-top: 6px;
        }
        .qr-wrapper {
            margin: 20px auto;
            padding: 12px;
            background: #ffffff;
            display: inline-block;
            border-radius: 12px;
            border: 1px solid #dae5e0;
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
            background-color: #164a3a;
            color: #ffffff !important;
            text-align: center;
            padding: 14px 0;
            border-radius: 50px;
            font-weight: bold;
            font-size: 14px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(22, 74, 58, 0.2);
            margin-top: 24px;
        }
        .footer {
            background-color: #f0f3ff;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #56615d;
            border-top: 1px solid #e1e8e5;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>TRAILHUB</h1>
            <p>E-Ticket Resmi Peserta</p>
        </div>

        <!-- Content -->
        <div class="content">
            <h2 style="font-size: 20px; font-weight: 800; margin-top: 0; color: #151c27;">Halo, {{ $registration->participant->nama_lengkap ?? $registration->user->name }}!</h2>
            <p style="font-size: 14px; color: #404944; line-height: 1.5; margin-bottom: 24px;">
                Selamat! Pembayaran Anda telah terkonfirmasi. Berikut adalah E-Ticket resmi Anda untuk berpartisipasi dalam event <strong>{{ $registration->eventCategory->event->nama_event ?? 'Trail Run' }}</strong>.
            </p>

            <!-- Ticket Card -->
            <div class="ticket-box">
                <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #56615d; font-weight: 700;">KODE E-TICKET</span>
                <div class="ticket-code">{{ $registration->ticket->kode_tiket ?? $registration->kode_pendaftaran }}</div>

                <div class="qr-wrapper">
                    @php
                        $qrData = route('tickets.show', $registration->kode_pendaftaran);
                        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($qrData);
                    @endphp
                    <img src="{{ $qrUrl }}" alt="QR Code E-Ticket" width="180" height="180" style="display: block;">
                </div>
                <p style="font-size: 11px; color: #56615d; margin: 4px 0 0 0;">Tunjukkan QR Code ini kepada panitia saat Check-In di lokasi event.</p>
            </div>

            <!-- Details -->
            <table class="details-table">
                <tr>
                    <td class="label">Nama Peserta</td>
                    <td class="value">{{ $registration->participant->nama_lengkap ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Event</td>
                    <td class="value">{{ $registration->eventCategory->event->nama_event ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Kategori</td>
                    <td class="value">{{ $registration->eventCategory->nama_kategori }} ({{ $registration->eventCategory->jarak }}K)</td>
                </tr>
                <tr>
                    <td class="label">Tanggal Event</td>
                    <td class="value">{{ \Carbon\Carbon::parse(optional($registration->eventCategory->event)->tanggal_mulai)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Ukuran Jersey</td>
                    <td class="value">{{ strtoupper($registration->participant->ukuran_jersey ?? 'M') }}</td>
                </tr>
                <tr>
                    <td class="label">Status Pembayaran</td>
                    <td class="value" style="color: #164a3a;">LUNAS (PAID)</td>
                </tr>
            </table>

            <a href="{{ route('tickets.show', $registration->kode_pendaftaran) }}" class="cta-button">
                Buka E-Ticket Lengkap di Browser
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
