@extends('layouts.app')
@section('title', 'Scan Tiket')
@section('page-title', 'Scan Tiket')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Verifikasi Tiket</h2>
        <p class="text-gray-500 text-sm mt-1">Scan QR code atau masukkan kode tiket untuk verifikasi kehadiran</p>
    </div>

    {{-- Flash messages --}}
    @if(session('scan_success'))
        <div class="flash-success mb-5 flex items-start gap-3">
            <i class="fa-solid fa-circle-check text-xl mt-0.5"></i>
            <div>
                <div class="font-semibold">Tiket Valid!</div>
                <div class="text-sm mt-0.5">{{ session('scan_success') }}</div>
            </div>
        </div>
    @endif
    @if(session('scan_error'))
        <div class="flash-error mb-5 flex items-start gap-3">
            <i class="fa-solid fa-circle-xmark text-xl mt-0.5"></i>
            <div>
                <div class="font-semibold">Verifikasi Gagal</div>
                <div class="text-sm mt-0.5">{{ session('scan_error') }}</div>
            </div>
        </div>
    @endif

    {{-- Scanner Card --}}
    <div class="card p-6 mb-5">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fa-solid fa-qrcode text-blue-500 text-lg"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Scanner QR Code</h3>
                <p class="text-xs text-gray-400">Arahkan kamera ke QR code pada tiket peserta</p>
            </div>
        </div>

        {{-- QR Video Area --}}
        <div class="relative bg-gray-900 rounded-2xl overflow-hidden mb-4" style="aspect-ratio: 4/3; max-height: 300px;">
            <video id="qr-video" class="w-full h-full object-cover" playsinline></video>
            {{-- Overlay frame --}}
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="w-48 h-48 relative">
                    <div class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-blue-400 rounded-tl-lg"></div>
                    <div class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-blue-400 rounded-tr-lg"></div>
                    <div class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-blue-400 rounded-bl-lg"></div>
                    <div class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-blue-400 rounded-br-lg"></div>
                    <div id="scan-line" class="absolute left-2 right-2 h-0.5 bg-blue-400 opacity-80" style="top:50%; animation: scanLine 2s ease-in-out infinite;"></div>
                </div>
            </div>
            {{-- Idle state --}}
            <div id="camera-idle" class="absolute inset-0 flex flex-col items-center justify-center text-white">
                <i class="fa-solid fa-camera text-4xl mb-3 opacity-40"></i>
                <p class="text-sm opacity-60">Kamera belum aktif</p>
            </div>
        </div>

        <div class="flex gap-3">
            <button id="btn-start-camera" onclick="startCamera()"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 transition-colors">
                <i class="fa-solid fa-camera"></i> Aktifkan Kamera
            </button>
            <button id="btn-stop-camera" onclick="stopCamera()" style="display:none;"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-gray-200 text-gray-700 rounded-xl font-semibold text-sm hover:bg-gray-300 transition-colors">
                <i class="fa-solid fa-stop"></i> Hentikan
            </button>
        </div>
    </div>

    {{-- Manual Input Card --}}
    <div class="card p-6 mb-5">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-xl bg-orange-50 flex items-center justify-center">
                <i class="fa-solid fa-keyboard text-orange-500 text-lg"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Input Manual</h3>
                <p class="text-xs text-gray-400">Ketik kode tiket secara manual (format: TKT-YYYY-NNN)</p>
            </div>
        </div>

        <form action="{{ route('scan.verify') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="text" name="ticket_code" id="ticket_code_input"
                placeholder="TKT-2025-001"
                value="{{ old('ticket_code') }}"
                class="flex-1 border border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-blue-500 font-mono uppercase tracking-wider
                    @error('ticket_code') border-red-400 @enderror">
            <button type="submit"
                class="px-5 py-2.5 bg-orange-500 text-white rounded-xl font-semibold text-sm hover:bg-orange-600 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass"></i> Verifikasi
            </button>
        </form>
        @error('ticket_code')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
        @enderror
    </div>

    {{-- Result Card (shown after successful scan) --}}
    @if(session('booking_result'))
    @php $b = session('booking_result'); @endphp
    <div class="card p-6 border-2 border-green-400">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fa-solid fa-circle-check text-green-500 text-2xl"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Tiket Terverifikasi</h3>
                <p class="text-xs text-gray-400 font-mono">{{ $b['ticket_code'] }}</p>
            </div>
            <span class="ml-auto status-badge status-disetujui">Hadir</span>
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-xs text-gray-400 mb-1">Nama Peserta</div>
                <div class="font-semibold text-gray-800">{{ $b['participant_name'] }}</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3">
                <div class="text-xs text-gray-400 mb-1">Jenis Tiket</div>
                <div class="font-semibold text-gray-800">{{ $b['ticket_type'] }}</div>
            </div>
            <div class="bg-gray-50 rounded-xl p-3 col-span-2">
                <div class="text-xs text-gray-400 mb-1">Acara</div>
                <div class="font-semibold text-gray-800">{{ $b['event_name'] }}</div>
            </div>
        </div>
    </div>
    @endif

    {{-- Scan History --}}
    <div class="card p-6 mt-5">
        <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-gray-400"></i>
            Riwayat Scan Hari Ini
        </h3>
        @forelse($todayScans as $scan)
        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
            <div>
                <div class="font-medium text-gray-800 text-sm">{{ $scan->participant_name }}</div>
                <div class="text-xs text-gray-400 font-mono">{{ $scan->ticket_code }} · {{ $scan->event->name ?? '-' }}</div>
            </div>
            <div class="text-right">
                <span class="status-badge status-disetujui text-xs">Hadir</span>
                <div class="text-xs text-gray-400 mt-1">{{ $scan->attended_at?->format('H:i') }}</div>
            </div>
        </div>
        @empty
        <div class="text-center py-8 text-gray-400">
            <i class="fa-solid fa-qrcode text-3xl mb-2 block opacity-30"></i>
            <p class="text-sm">Belum ada scan hari ini</p>
        </div>
        @endforelse
    </div>

</div>

<style>
@keyframes scanLine {
    0%   { top: 10%; }
    50%  { top: 85%; }
    100% { top: 10%; }
}
</style>

<script src="https://unpkg.com/jsqr@1.4.0/dist/jsQR.js"></script>
<script>
let stream = null;
let scanInterval = null;
let canvas = document.createElement('canvas');
let ctx = canvas.getContext('2d');

async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'environment' }
        });
        const video = document.getElementById('qr-video');
        video.srcObject = stream;
        video.play();

        document.getElementById('camera-idle').style.display = 'none';
        document.getElementById('btn-start-camera').style.display = 'none';
        document.getElementById('btn-stop-camera').style.display = 'flex';

        video.addEventListener('loadeddata', () => {
            scanInterval = setInterval(() => scanFrame(video), 300);
        });
    } catch (err) {
        alert('Tidak dapat mengakses kamera: ' + err.message);
    }
}

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    if (scanInterval) {
        clearInterval(scanInterval);
        scanInterval = null;
    }
    document.getElementById('camera-idle').style.display = 'flex';
    document.getElementById('btn-start-camera').style.display = 'flex';
    document.getElementById('btn-stop-camera').style.display = 'none';
}

function scanFrame(video) {
    if (video.readyState !== video.HAVE_ENOUGH_DATA) return;
    canvas.width  = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.drawImage(video, 0, 0);
    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const code = jsQR(imageData.data, imageData.width, imageData.height, {
        inversionAttempts: 'dontInvert'
    });
    if (code) {
        const text = code.data.trim().toUpperCase();
        if (text.startsWith('TKT-')) {
            stopCamera();
            submitCode(text);
        }
    }
}

function submitCode(code) {
    document.getElementById('ticket_code_input').value = code;
    // Auto-submit
    const form = document.getElementById('ticket_code_input').closest('form');
    form.submit();
}
</script>
@endsection