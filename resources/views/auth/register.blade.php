<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - Daftar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f0; }
        .auth-card { background: white; border-radius: 20px; box-shadow: 0 8px 40px rgba(0,0,0,0.08); }
        .sidebar-panel { background: linear-gradient(160deg, #1e3a8a 0%, #1e40af 60%, #2563eb 100%); border-radius: 20px 0 0 20px; }
        .input-field { border: 1.5px solid #e5e7eb; border-radius: 10px; padding: 11px 14px; width: 100%; outline: none; transition: border 0.2s; font-size: 14px; }
        .input-field:focus { border-color: #2563eb; }
        .input-error { border-color: #f87171 !important; }
        .error-msg { color: #dc2626; font-size: 12px; margin-top: 4px; }
        .btn-primary { background: #2563eb; color: white; border-radius: 12px; padding: 12px; width: 100%; font-weight: 600; font-size: 15px; transition: all 0.2s; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
<div class="auth-card w-full max-w-4xl flex overflow-hidden" style="min-height: 540px;">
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
            <h2 class="text-white text-2xl font-bold mb-3">Bergabung dengan EventHub</h2>
            <p class="text-blue-200 text-sm leading-relaxed">Buat akun dan mulai kelola semua acara kampus Anda dalam satu platform.</p>
        </div>
        <div class="space-y-3">
            <div class="flex items-center gap-3 text-blue-100 text-sm"><i class="fa-solid fa-check-circle text-green-300"></i> Gratis & mudah digunakan</div>
            <div class="flex items-center gap-3 text-blue-100 text-sm"><i class="fa-solid fa-check-circle text-green-300"></i> Akses penuh semua fitur</div>
            <div class="flex items-center gap-3 text-blue-100 text-sm"><i class="fa-solid fa-check-circle text-green-300"></i> Data aman & terpercaya</div>
        </div>
    </div>

    <!-- Right panel -->
    <div class="flex-1 p-10 flex flex-col justify-center">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Buat Akun Baru</h1>
            <p class="text-gray-500 text-sm">Isi data di bawah untuk mendaftar</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap Anda"
                    class="input-field @error('name') input-error @enderror">
                @error('name')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@kampus.ac.id"
                    class="input-field @error('email') input-error @enderror">
                @error('email')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter"
                        class="input-field pr-10 @error('password') input-error @enderror">
                    <button type="button" onclick="togglePw('password','pw-icon')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fa-regular fa-eye" id="pw-icon"></i>
                    </button>
                </div>
                @error('password')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password2" placeholder="Ulangi password"
                        class="input-field pr-10">
                    <button type="button" onclick="togglePw('password2','pw-icon2')" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                        <i class="fa-regular fa-eye" id="pw-icon2"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-primary">Daftar Sekarang</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
function togglePw(id, iconId) {
    const pw = document.getElementById(id);
    const ic = document.getElementById(iconId);
    pw.type = pw.type === 'password' ? 'text' : 'password';
    ic.className = pw.type === 'password' ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
}
</script>
</body>
</html>