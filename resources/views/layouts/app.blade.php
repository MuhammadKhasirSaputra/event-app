{{-- ============================================================
     layouts/app.blade.php  — Updated with Pembayaran menu
     ============================================================ --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        :root {
            --sidebar-bg: #1e3a8a;
            --sidebar-active: #2563eb;
            --accent-orange: #f97316;
            --bg-main: #f5f5f0;
        }
        body { background: var(--bg-main); font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%); min-height: 100vh; width: 260px; }
        .sidebar-link { color: rgba(255,255,255,0.75); transition: all 0.2s; border-radius: 10px; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.15); color: white; }
        .sidebar-link.active { background: #2563eb; }
        .sidebar-section { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.35); padding: 16px 12px 6px; }
        .card { background: white; border-radius: 16px; }
        .status-badge { border-radius: 20px; padding: 4px 12px; font-size: 12px; font-weight: 600; }
        .status-aktif { background: #dcfce7; color: #16a34a; }
        .status-akan-datang { background: #dbeafe; color: #2563eb; }
        .status-selesai { background: #f3f4f6; color: #6b7280; }
        .status-disetujui { background: #dcfce7; color: #16a34a; }
        .status-menunggu { background: #fff7ed; color: #ea580c; }
        .status-ditolak { background: #fef2f2; color: #dc2626; }
        .progress-bar { height: 6px; border-radius: 3px; background: linear-gradient(90deg, #6366f1, #f97316); }
        .btn-primary { background: #2563eb; color: white; border-radius: 12px; padding: 10px 24px; font-weight: 600; transition: all 0.2s; display:inline-flex; align-items:center; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-gradient { background: linear-gradient(135deg, #6366f1, #f97316); color: white; border-radius: 12px; padding: 10px 24px; font-weight: 600; display:inline-flex; align-items:center; }
        .category-badge { border-radius: 20px; padding: 3px 10px; font-size: 11px; font-weight: 600; }
        .cat-konferensi { background: #dbeafe; color: #1d4ed8; }
        .cat-workshop { background: #f3e8ff; color: #7c3aed; }
        .cat-seminar { background: #fce7f3; color: #be185d; }
        .cat-karir { background: #fef9c3; color: #a16207; }
        .cat-sosial { background: #dcfce7; color: #166534; }
        .flash-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; }
        .flash-error { background: #fef2f2; border: 1px solid #fca5a5; color: #dc2626; border-radius: 10px; padding: 12px 16px; margin-bottom: 16px; }
        @media (max-width: 768px) { .sidebar { display: none; } }
    </style>
</head>
<body>
<div class="flex">

    <!-- ── Sidebar ──────────────────────────────────────────── -->
    <aside class="sidebar fixed top-0 left-0 z-30 flex flex-col p-4 overflow-y-auto">

        <!-- Logo -->
        <div class="flex items-center gap-3 mb-8 px-2 pt-2">
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                <i class="fa-regular fa-calendar text-white text-lg"></i>
            </div>
            <div>
                <div class="text-white font-bold text-lg leading-none">EventHub</div>
                <div class="text-blue-200 text-xs">Acara Kampus</div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 space-y-0.5">

            {{-- UTAMA --}}
            <div class="sidebar-section">Utama</div>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-table-cells-large w-5"></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ route('calendar.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-days w-5"></i>
                <span class="font-medium">Kalender</span>
            </a>

            {{-- ACARA & TIKET --}}
            <div class="sidebar-section">Acara & Tiket</div>

            <a href="{{ route('events.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="fa-regular fa-calendar w-5"></i>
                <span class="font-medium">Acara</span>
            </a>

            <a href="{{ route('bookings.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('bookings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket w-5"></i>
                <span class="font-medium">Pemesanan</span>
            </a>

            {{-- ✅ MENU PEMBAYARAN BARU --}}
            <a href="{{ route('payments.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-credit-card w-5"></i>
                <span class="font-medium">Pembayaran</span>
            </a>

            <a href="{{ route('scan.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('scan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-qrcode w-5"></i>
                <span class="font-medium">Scan Tiket</span>
            </a>

            {{-- LAPORAN & ADMIN --}}
            <div class="sidebar-section">Laporan & Admin</div>

            <a href="{{ route('reports.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="fa-regular fa-file-lines w-5"></i>
                <span class="font-medium">Laporan</span>
            </a>

            @if(auth()->user()->role === 'admin')
            <a href="{{ route('users.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear w-5"></i>
                <span class="font-medium">Pengguna</span>
            </a>
            @endif

        </nav>

        <!-- User + Logout -->
        <div class="mt-auto pt-4 border-t border-white/20">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-white text-sm font-medium truncate">{{ auth()->user()->name }}</div>
                    <div class="text-blue-200 text-xs truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link flex items-center gap-3 px-3 py-2.5 w-full text-left">
                    <i class="fa-solid fa-right-from-bracket w-5"></i>
                    <span class="font-medium">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ── Main content ──────────────────────────────────────── -->
    <main class="ml-[260px] flex-1 min-h-screen">
        <!-- Top bar -->
        <div class="bg-white border-b border-gray-100 px-8 py-4 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button class="text-gray-500 hover:text-gray-700 md:hidden">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="text-xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ auth()->user()->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' }}">
                    <i class="fa-solid {{ auth()->user()->role === 'admin' ? 'fa-shield-halved' : 'fa-user-tie' }} mr-1"></i>
                    {{ ucfirst(auth()->user()->role) }}
                </span>
                <div class="text-sm text-gray-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>

        <!-- Page content -->
        <div class="p-8">
            @if(session('success'))
                <div class="flash-success flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>{{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flash-error flex items-center gap-2">
                    <i class="fa-solid fa-circle-xmark"></i>{{ session('error') }}
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>