<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket – {{ $booking->ticket_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .ticket-wrapper {
            width: 100%;
            max-width: 680px;
        }

        /* Print button - tidak muncul saat print */
        .print-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            justify-content: flex-end;
        }
        .btn-print {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-close-tab {
            background: #6b7280;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        /* Ticket Card */
        .ticket {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            position: relative;
        }

        /* Header Gradient */
        .ticket-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
            padding: 32px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .ticket-header::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }
        .ticket-header::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -40px;
            width: 250px; height: 250px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        .event-org {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.75;
            margin-bottom: 8px;
        }
        .event-name {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 6px;
            position: relative;
            z-index: 1;
        }
        .event-category {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Status Banner */
        @php $isValid = $booking->status === 'Disetujui' || $booking->status === 'Hadir'; @endphp
        .status-banner {
            background: {{ $isValid ? '#dcfce7' : ($booking->status === 'Menunggu' ? '#fef9c3' : '#fee2e2') }};
            color: {{ $isValid ? '#166534' : ($booking->status === 'Menunggu' ? '#854d0e' : '#991b1b') }};
            text-align: center;
            padding: 8px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Body: Info + QR */
        .ticket-body {
            display: flex;
            gap: 0;
        }

        /* Left: Event Details */
        .ticket-info {
            flex: 1;
            padding: 32px 36px;
            border-right: 2px dashed #e5e7eb;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-item label {
            display: block;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ca3af;
            margin-bottom: 4px;
        }
        .info-item .value {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
        }
        .info-item.full-width {
            grid-column: 1 / -1;
        }

        /* Divider */
        .ticket-divider {
            margin: 24px 36px;
            border: none;
            border-top: 1px dashed #d1d5db;
        }

        /* Attendee */
        .attendee-section {
            padding: 0 36px 24px;
        }
        .attendee-section label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9ca3af;
            display: block;
            margin-bottom: 4px;
        }
        .attendee-name {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }
        .attendee-email {
            font-size: 13px;
            color: #6b7280;
        }

        /* Right: QR Side */
        .ticket-qr {
            width: 200px;
            min-width: 200px;
            padding: 32px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
        }
        .ticket-qr svg, .ticket-qr img {
            width: 140px;
            height: 140px;
        }
        .ticket-code {
            margin-top: 12px;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            font-weight: 700;
            color: #1e3a8a;
            text-align: center;
            letter-spacing: 1px;
        }
        .scan-hint {
            margin-top: 8px;
            font-size: 10px;
            color: #9ca3af;
            text-align: center;
        }

        /* Footer */
        .ticket-footer {
            background: #1e3a8a;
            color: rgba(255,255,255,0.6);
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
        }
        .ticket-footer strong {
            color: white;
        }

        /* Watermark for invalid tickets */
        @if(!$isValid)
        .ticket::after {
            content: '{{ strtoupper($booking->status) }}';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 80px;
            font-weight: 900;
            color: rgba(239,68,68,0.12);
            pointer-events: none;
            letter-spacing: 4px;
            white-space: nowrap;
        }
        @endif

        /* PRINT STYLES */
        @media print {
            body { background: white; padding: 0; }
            .print-bar { display: none !important; }
            .ticket { box-shadow: none; border-radius: 0; }
            .ticket-wrapper { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="ticket-wrapper">
    {{-- Print buttons --}}
    <div class="print-bar">
        <button class="btn-close-tab" onclick="window.close()">✕ Tutup</button>
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Tiket</button>
    </div>

    <div class="ticket">
        {{-- Header --}}
        <div class="ticket-header">
            <p class="event-org">{{ $booking->event->organizer }}</p>
            <h1 class="event-name">{{ $booking->event->name }}</h1>
            <span class="event-category">{{ $booking->event->category }}</span>
        </div>

        {{-- Status Banner --}}
        <div class="status-banner">
            @if($booking->status === 'Hadir')
                ✅ TIKET SUDAH DIGUNAKAN — Check-in: {{ $booking->attended_at?->format('d M Y, H:i') }}
            @elseif($booking->status === 'Disetujui')
                ✅ TIKET VALID — Siap untuk Check-in
            @elseif($booking->status === 'Menunggu')
                ⏳ MENUNGGU KONFIRMASI — Tiket belum aktif
            @else
                ❌ TIKET TIDAK VALID — Pemesanan ditolak
            @endif
        </div>

        {{-- Body --}}
        <div class="ticket-body">
            {{-- Info Acara + Peserta --}}
            <div style="flex:1; display:flex; flex-direction:column;">
                <div class="ticket-info">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Tanggal</label>
                            <div class="value">{{ \Carbon\Carbon::parse($booking->event->event_date)->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="info-item">
                            <label>Waktu</label>
                            <div class="value">{{ $booking->event->start_time }} – {{ $booking->event->end_time }}</div>
                        </div>
                        <div class="info-item full-width">
                            <label>Lokasi</label>
                            <div class="value">{{ $booking->event->location }}</div>
                        </div>
                    </div>
                </div>

                <hr class="ticket-divider">

                <div class="attendee-section">
                    <label>Peserta</label>
                    <div class="attendee-name">{{ $booking->name }}</div>
                    <div class="attendee-email">{{ $booking->email }}</div>
                    @if($booking->phone)
                    <div class="attendee-email" style="margin-top:2px;">{{ $booking->phone }}</div>
                    @endif
                </div>
            </div>

            {{-- QR Side --}}
            <div class="ticket-qr">
                {!! QrCode::size(140)->errorCorrection('H')->generate($booking->ticket_code) !!}
                <div class="ticket-code">{{ $booking->ticket_code }}</div>
                <div class="scan-hint">Scan untuk verifikasi</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="ticket-footer">
            <span>EventHub &mdash; Sistem Manajemen Acara</span>
            <span>Dicetak: <strong>{{ now()->format('d M Y, H:i') }}</strong></span>
        </div>
    </div>
</div>

</body>
</html>