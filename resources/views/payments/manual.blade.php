@extends('layouts.app')
@section('title', 'Transfer Manual')

@section('content')
<div class="container-fluid px-4" style="max-width: 700px; margin: 0 auto;">

    <div class="text-center mb-5">
        <h2 class="fw-bold fs-3 mb-1">Transfer Manual</h2>
        <p class="text-muted">Transfer ke salah satu rekening di bawah, lalu upload bukti bayar</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-3 mb-4">{{ session('error') }}</div>
    @endif

    {{-- Total yang harus dibayar --}}
    <div class="card border-0 rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg,#1e3a8a,#2563eb);">
        <div class="p-4 text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="opacity-75 small mb-1">Total yang harus ditransfer</p>
                    <h2 class="fw-bold mb-0">Rp {{ number_format($payment->amount, 0, ',', '.') }}</h2>
                    <p class="opacity-75 small mt-1 mb-0">Kode: <span class="font-monospace fw-semibold">{{ $payment->payment_code }}</span></p>
                </div>
                <div class="text-end">
                    <p class="opacity-75 small mb-1">Batas waktu</p>
                    <p class="fw-semibold mb-0">{{ $payment->expires_at?->format('d M Y') }}</p>
                    <p class="opacity-75 small mb-0">{{ $payment->expires_at?->format('H:i') }} WIB</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekening Tujuan --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h6 class="fw-semibold mb-3">Rekening Tujuan Transfer</h6>
        <div class="d-flex flex-column gap-3">
            @foreach($bankAccounts as $bank)
            <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-2 bg-primary bg-opacity-10 px-3 py-2">
                        <span class="fw-bold text-primary small">{{ $bank['bank'] }}</span>
                    </div>
                    <div>
                        <div class="fw-semibold font-monospace">{{ $bank['number'] }}</div>
                        <div class="text-muted small">a.n. {{ $bank['name'] }}</div>
                    </div>
                </div>
                <button class="btn btn-sm btn-outline-secondary copy-btn"
                        data-value="{{ $bank['number'] }}">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
            @endforeach
        </div>
        <div class="alert border rounded-3 mt-3 mb-0 d-flex gap-2" style="background:#eff6ff;border-color:#bfdbfe !important;">
            <i class="fas fa-info-circle text-primary mt-1 flex-shrink-0"></i>
            <span class="small text-muted">Transfer tepat nominal <strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
            agar proses konfirmasi lebih cepat.</span>
        </div>
    </div>

    {{-- Upload Bukti --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h6 class="fw-semibold mb-3">Upload Bukti Transfer</h6>
        <form action="{{ route('payments.upload-proof', $booking) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label text-muted small fw-semibold">Nama Bank yang digunakan <span class="text-danger">*</span></label>
                <select name="bank_name" class="form-select rounded-3 @error('bank_name') is-invalid @enderror" required>
                    <option value="">Pilih bank...</option>
                    <option value="BCA">BCA</option>
                    <option value="Mandiri">Mandiri</option>
                    <option value="BRI">BRI</option>
                    <option value="BNI">BNI</option>
                    <option value="BSI">BSI</option>
                    <option value="CIMB Niaga">CIMB Niaga</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-muted small fw-semibold">Nama Pengirim <span class="text-danger">*</span></label>
                <input type="text" name="account_name"
                       value="{{ old('account_name', $booking->participant_name) }}"
                       class="form-control rounded-3 @error('account_name') is-invalid @enderror"
                       placeholder="Nama sesuai rekening" required>
                @error('account_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label text-muted small fw-semibold">Foto / Screenshot Bukti Transfer <span class="text-danger">*</span></label>
                <div class="border-2 border-dashed rounded-3 p-4 text-center" style="border: 2px dashed #d1d5db; cursor:pointer;"
                     id="drop-area" onclick="document.getElementById('proof-input').click()">
                    <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2 d-block"></i>
                    <p class="text-muted small mb-0" id="file-label">Klik atau drag & drop gambar bukti transfer</p>
                    <p class="text-muted" style="font-size:11px;">JPG, PNG, maks 2MB</p>
                    <img id="preview-img" src="" class="mt-2 rounded-2 d-none" style="max-height:150px;">
                </div>
                <input type="file" name="proof" id="proof-input" accept="image/*" class="d-none @error('proof') is-invalid @enderror" required>
                @error('proof') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold rounded-3">
                <i class="fas fa-paper-plane me-2"></i>Kirim Bukti Pembayaran
            </button>
        </form>
    </div>

    <div class="text-center">
        <a href="{{ route('payments.show', $booking) }}" class="text-muted small">
            <i class="fas fa-arrow-left me-1"></i>Ganti metode pembayaran
        </a>
    </div>
</div>

<script>
// Preview gambar
document.getElementById('proof-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    document.getElementById('file-label').textContent = file.name;
    const reader = new FileReader();
    reader.onload = (ev) => {
        const img = document.getElementById('preview-img');
        img.src = ev.target.result;
        img.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});

// Copy rekening
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        navigator.clipboard.writeText(this.dataset.value).then(() => {
            const orig = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check text-success"></i>';
            setTimeout(() => this.innerHTML = orig, 1500);
        });
    });
});
</script>
@endsection
