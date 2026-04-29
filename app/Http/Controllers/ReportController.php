<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::withCount(['bookings as total_bookings' => function ($q) {
            $q->where('status', 'Disetujui');
        }])->withSum(['bookings as total_revenue' => function ($q) {
            $q->where('status', 'Disetujui');
        }], 'price');

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        $events = $query->latest()->get();

        $totalEvents    = $events->count();
        $totalBookings  = $events->sum('total_bookings');
        $totalRevenue   = $events->sum('total_revenue');
        $avgPerBooking  = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;

        return view('reports.index', compact(
            'events', 'totalEvents', 'totalBookings', 'totalRevenue', 'avgPerBooking'
        ));
    }

    /**
     * Export PDF - HTML yang di-stream sebagai PDF via browser print
     * Tombol "Tutup" menggunakan history.back() sebagai fallback window.close()
     */
    public function exportPdf(Request $request)
    {
        $events = Event::withCount(['bookings as total_bookings' => function ($q) {
            $q->where('status', 'Disetujui');
        }])->withSum(['bookings as total_revenue' => function ($q) {
            $q->where('status', 'Disetujui');
        }], 'price')->latest()->get();

        $totalBookings = $events->sum('total_bookings');
        $totalRevenue  = $events->sum('total_revenue');
        $generatedAt   = now()->translatedFormat('d F Y H:i');

        $html = '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Acara - EventHub</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: Arial, sans-serif; font-size: 12px; color: #1f2937; background: white; }
  .header { background: linear-gradient(135deg, #1e3a8a, #2563eb); color: white; padding: 24px 32px; margin-bottom: 24px; }
  .header h1 { font-size: 22px; font-weight: bold; }
  .header p { font-size: 12px; opacity: 0.8; margin-top: 4px; }
  .stats { display: flex; gap: 16px; padding: 0 32px; margin-bottom: 24px; }
  .stat-box { flex: 1; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px; text-align: center; }
  .stat-box .val { font-size: 20px; font-weight: bold; color: #1e3a8a; }
  .stat-box .lbl { font-size: 11px; color: #6b7280; margin-top: 2px; }
  .section { padding: 0 32px; margin-bottom: 24px; }
  .section h2 { font-size: 14px; font-weight: bold; margin-bottom: 10px; color: #374151; border-bottom: 2px solid #e5e7eb; padding-bottom: 6px; }
  table { width: 100%; border-collapse: collapse; font-size: 11px; }
  thead tr { background: #1e3a8a; color: white; }
  thead th { padding: 8px 10px; text-align: left; font-weight: 600; }
  tbody tr:nth-child(even) { background: #f9fafb; }
  tbody td { padding: 8px 10px; border-bottom: 1px solid #f3f4f6; }
  tfoot tr { background: #f3f4f6; font-weight: bold; }
  tfoot td { padding: 8px 10px; border-top: 2px solid #e5e7eb; }
  .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 10px; font-weight: 600; }
  .badge-aktif { background: #dcfce7; color: #166534; }
  .badge-akan { background: #dbeafe; color: #1d4ed8; }
  .badge-selesai { background: #f3f4f6; color: #6b7280; }
  .badge-konferensi { background: #dbeafe; color: #1d4ed8; }
  .badge-workshop { background: #f3e8ff; color: #7c3aed; }
  .badge-seminar { background: #fce7f3; color: #be185d; }
  .badge-karir { background: #fef9c3; color: #a16207; }
  .badge-sosial { background: #dcfce7; color: #166534; }
  .footer { text-align: center; font-size: 10px; color: #9ca3af; margin-top: 32px; padding: 16px 32px; border-top: 1px solid #e5e7eb; }
  .toolbar {
    position: fixed; top: 0; left: 0; right: 0;
    background: #1e3a8a;
    padding: 12px 24px;
    display: flex;
    gap: 10px;
    align-items: center;
    z-index: 999;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  }
  .toolbar span { color: white; font-weight: bold; font-size: 15px; flex: 1; }
  .btn-print {
    background: #f97316; color: white; border: none;
    padding: 9px 20px; border-radius: 8px; cursor: pointer;
    font-size: 13px; font-weight: 600;
  }
  .btn-close {
    background: #dc2626; color: white; border: none;
    padding: 9px 20px; border-radius: 8px; cursor: pointer;
    font-size: 13px; font-weight: 600; text-decoration: none;
    display: inline-block; line-height: 1;
  }
  .page-body { padding-top: 60px; }
  @media print {
    .toolbar { display: none !important; }
    .page-body { padding-top: 0; }
    body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }
</style>
</head>
<body>

<!-- Fixed toolbar - selalu terlihat -->
<div class="toolbar">
  <span>📋 Laporan Acara EventHub</span>
  <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
  <a class="btn-close" href="javascript:void(0)" onclick="closePage()">✕ Tutup</a>
</div>

<div class="page-body">

<div class="header">
  <h1>📋 Laporan Acara Kampus</h1>
  <p>EventHub &nbsp;|&nbsp; Digenerate: ' . $generatedAt . '</p>
</div>

<div class="stats">
  <div class="stat-box">
    <div class="val">' . $events->count() . '</div>
    <div class="lbl">Total Acara</div>
  </div>
  <div class="stat-box">
    <div class="val">' . number_format($totalBookings) . '</div>
    <div class="lbl">Total Pemesanan</div>
  </div>
  <div class="stat-box">
    <div class="val">Rp ' . number_format($totalRevenue, 0, ',', '.') . '</div>
    <div class="lbl">Total Pendapatan</div>
  </div>
  <div class="stat-box">
    <div class="val">Rp ' . number_format($totalBookings > 0 ? $totalRevenue / $totalBookings : 0, 0, ',', '.') . '</div>
    <div class="lbl">Rata-rata/Pemesanan</div>
  </div>
</div>

<div class="section">
  <h2>Detail Per Acara</h2>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Acara</th>
        <th>Tanggal</th>
        <th>Kategori</th>
        <th>Status</th>
        <th style="text-align:right">Pemesanan</th>
        <th style="text-align:right">Pendapatan</th>
      </tr>
    </thead>
    <tbody>';

        foreach ($events as $i => $event) {
            $catKey = strtolower($event->category);
            $statusKey = $event->status === 'Aktif' ? 'aktif' : ($event->status === 'Akan Datang' ? 'akan' : 'selesai');
            $html .= '<tr>
        <td>' . ($i + 1) . '</td>
        <td><strong>' . htmlspecialchars($event->name) . '</strong></td>
        <td>' . $event->event_date->format('d M Y') . '</td>
        <td><span class="badge badge-' . $catKey . '">' . $event->category . '</span></td>
        <td><span class="badge badge-' . $statusKey . '">' . $event->status . '</span></td>
        <td style="text-align:right">' . number_format($event->total_bookings) . '</td>
        <td style="text-align:right">Rp ' . number_format($event->total_revenue ?? 0, 0, ',', '.') . '</td>
      </tr>';
        }

        $html .= '
    </tbody>
    <tfoot>
      <tr>
        <td colspan="5">Total Keseluruhan</td>
        <td style="text-align:right">' . number_format($totalBookings) . '</td>
        <td style="text-align:right">Rp ' . number_format($totalRevenue, 0, ',', '.') . '</td>
      </tr>
    </tfoot>
  </table>
</div>

<div class="footer">
  Dokumen ini digenerate otomatis oleh sistem EventHub &nbsp;|&nbsp; ' . $generatedAt . '
</div>

</div><!-- end .page-body -->

<script>
function closePage() {
  // Coba window.close() dulu, jika gagal gunakan history.back()
  var closed = false;
  try {
    window.close();
    // Jika window.close() tidak langsung menutup, beri jeda lalu cek
    setTimeout(function() {
      if (!closed) {
        window.history.back();
      }
    }, 300);
  } catch(e) {
    window.history.back();
  }
}
</script>
</body>
</html>';

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    /**
     * Export CSV (Excel-compatible)
     */
    public function exportExcel(Request $request)
    {
        $events = Event::withCount(['bookings as total_bookings' => function ($q) {
            $q->where('status', 'Disetujui');
        }])->withSum(['bookings as total_revenue' => function ($q) {
            $q->where('status', 'Disetujui');
        }], 'price')->latest()->get();

        $filename = 'laporan-acara-' . date('Y-m-d') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($events) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['Nama Acara', 'Tanggal', 'Kategori', 'Status', 'Pemesanan', 'Pendapatan (Rp)']);
            foreach ($events as $event) {
                fputcsv($file, [
                    $event->name,
                    $event->event_date->format('d F Y'),
                    $event->category,
                    $event->status,
                    $event->total_bookings,
                    $event->total_revenue ?? 0,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}