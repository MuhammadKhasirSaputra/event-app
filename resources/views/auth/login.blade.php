<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f0; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 8px 40px rgba(0,0,0,0.08); }
        .sidebar-panel { background: linear-gradient(160deg, #1e3a8a 0%, #1e40af 60%, #2563eb 100%); border-radius: 20px 0 0 20px; }
        .input-field { border: 1.5px solid #e5e7eb; border-radius: 10px; padding: 11px 14px; width: 100%; outline: none; transition: border 0.2s; font-size: 14px; }
        .input-field:focus { border-color: #2563eb; }
        .btn-primary { background: #2563eb; color: white; border-radius: 12px; padding: 12px; width: 100%; font-weight: 600; font-size: 15px; transition: all 0.2s; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<div class="auth-card w-full max-w-4xl flex overflow-hidden" style="min-height: 520px;">
    <!-- Left panel -->
    <div class="sidebar-panel hidden md:flex flex-col justify-between p-10 w-5/12">
        <div>
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <i class="fa-regular fa-calendar text-white text-lg"></i>
                </div>
                <div>
                    <div class="text-white font-bold text-xl">EventHub</div>
                    <div class="text-blue-200 text-xs">Acara Kampus</div>
                </div>
            </div>
            <h2 class="text-white text-2xl font-bold mb-3">Kelola Acara Kampus dengan Mudah</h2>
            <p class="text-blue-200 text-sm leading-relaxed">Platform terpadu untuk mengelola acara, pemesanan tiket, dan laporan kampus Anda.</p>
        </div>
        <div class="space-y-3">
            <div class="flex items-center gap-3 text-blue-100 text-sm"><i class="fa-solid fa-check-circle text-green-300"></i> Manajemen acara lengkap</div>
            <div class="flex items-center gap-3 text-blue-100 text-sm"><i class="fa-solid fa-check-circle text-green-300"></i> Kelola pemesanan & tiket</div>
            <div class="flex items-center gap-3 text-blue-100 text-sm"><i class="fa-solid fa-check-circle text-green-300"></i> Laporan & analitik real-time</div>
        </div>
    </div>

    <!-- Right panel - Login form -->
    <div class="flex-1 p-10 flex flex-col justify-center">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Selamat Datang!</h1>
            <p class="text-gray-500 text-sm">Masuk ke akun EventHub Anda</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-10 p-3 mb-4 text-sm rounded-lg">
                <i class="fa-solid fa-circle-xmark mr-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@kampus.ac.id"
                    class="input-field @error('email') border-red-400 @enderror">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="••••••••" class="input-field pr-10">
                    <button type="button" onclick="togglePw()" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fa-regular fa-eye" id="pw-icon"></i>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" id="remember" class="rounded">
                <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
            </div>
            <button type="submit" class="btn-primary">Masuk</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>

<script>
function togglePw() {
    const pw = document.getElementById('password');
    const ic = document.getElementById('pw-icon');
    pw.type = pw.type === 'password' ? 'text' : 'password';
    ic.className = pw.type === 'password' ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
}
</script>
</body>
</html>