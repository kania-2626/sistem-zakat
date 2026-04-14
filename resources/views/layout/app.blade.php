<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'BMH Kaltim' }} — Baitul Maal Hidayatullah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ── THEME VARIABLES ── */
        :root {
            --bmh-green:       #1a6b3a;
            --bmh-green-dark:  #145530;
            --bmh-gold:        #f0c040;
            --bmh-gold-dark:   #c8a020;

            --bg-body:         #f4f6f5;
            --bg-sidebar:      #1a6b3a;
            --bg-card:         #ffffff;
            --bg-navbar:       #ffffff;
            --text-primary:    #1a1a1a;
            --text-secondary:  #6c757d;
            --text-sidebar:    #ffffff;
            --border-color:    #dee2e6;
            --input-bg:        #ffffff;
            --input-text:      #1a1a1a;
            --table-stripe:    #f8f9fa;
        }

        [data-theme="dark"] {
            --bg-body:        #0f1512;
            --bg-sidebar:     #0d2b1a;
            --bg-card:        #1a2820;
            --bg-navbar:      #152210;
            --text-primary:   #e8f5e9;
            --text-secondary: #90a896;
            --text-sidebar:   #c8e6c9;
            --border-color:   #2e4a38;
            --input-bg:       #1e3328;
            --input-text:     #e8f5e9;
            --table-stripe:   #1e3328;
        }

        /* ── BASE ── */
        * { transition: background-color 0.3s, color 0.2s, border-color 0.2s; }
        body {
            background-color: var(--bg-body);
            color: var(--text-primary);
            font-family: 'Segoe UI', sans-serif;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: 240px;
            min-height: 100vh;
            background-color: var(--bg-sidebar);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-brand-logo {
            width: 38px; height: 38px;
            background: var(--bmh-gold);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 18px; color: var(--bmh-green);
        }
        .sidebar-brand-text { color: #fff; font-size: 13px; font-weight: 600; line-height: 1.3; }
        .sidebar-brand-sub  { color: rgba(255,255,255,0.65); font-size: 10px; }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .nav-section-label {
            font-size: 10px; text-transform: uppercase; letter-spacing: 1px;
            color: rgba(255,255,255,0.45); padding: 0.5rem 1.2rem 0.3rem;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 0.65rem 1.2rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 14px;
            border-left: 3px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-left-color: var(--bmh-gold);
        }
        .sidebar-link i { width: 18px; text-align: center; font-size: 15px; }
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        /* ── NAVBAR ── */
        #navbar {
            background-color: var(--bg-navbar);
            border-bottom: 1px solid var(--border-color);
            padding: 0.6rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 999;
        }
        .navbar-title { font-size: 15px; font-weight: 600; color: var(--text-primary); }

        /* ── MAIN CONTENT ── */
        #main-content {
            margin-left: 240px;
            min-height: 100vh;
            display: flex; flex-direction: column;
        }
        .page-content { padding: 1.5rem; flex: 1; }

        /* ── CARDS ── */
        .card {
            background-color: var(--bg-card);
            border-color: var(--border-color);
        }
        .card-header.bmh-header {
            background: linear-gradient(135deg, var(--bmh-green), var(--bmh-green-dark));
            color: #fff; border: none;
        }

        /* ── FORMS ── */
        .form-control, .form-select {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: var(--border-color);
        }
        .form-control:focus, .form-select:focus {
            background-color: var(--input-bg);
            color: var(--input-text);
            border-color: var(--bmh-green);
            box-shadow: 0 0 0 0.2rem rgba(26,107,58,0.2);
        }

        /* ── TABLE ── */
        .table { color: var(--text-primary); }
        .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: var(--table-stripe); color: var(--text-primary); }
        .table > :not(caption) > * > * { border-color: var(--border-color); }

        /* ── KPI CARDS ── */
        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
        }
        .kpi-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-secondary); margin-bottom: 6px; }
        .kpi-value { font-size: 22px; font-weight: 600; color: var(--text-primary); }
        .kpi-sub   { font-size: 12px; margin-top: 4px; }
        .kpi-green { color: var(--bmh-green); }
        .kpi-gold  { color: var(--bmh-gold-dark); }
        .kpi-red   { color: #dc3545; }

        /* ── BADGE STATUS ── */
        .badge-pending  { background: #fff3cd; color: #856404; }
        .badge-valid    { background: #d1e7dd; color: #0a5c36; }
        .badge-ditolak  { background: #f8d7da; color: #721c24; }
        [data-theme="dark"] .badge-pending { background: #3a2e00; color: #ffc107; }
        [data-theme="dark"] .badge-valid   { background: #0a2e1a; color: #4caf50; }
        [data-theme="dark"] .badge-ditolak { background: #2e0a0a; color: #f44336; }

        /* ── PROGRESS BAR ── */
        .progress { background-color: var(--border-color); }
        .progress-bar-bmh { background: linear-gradient(90deg, var(--bmh-green), var(--bmh-gold)); }

        /* ── DARK MODE TOGGLE ── */
        .toggle-switch {
            position: relative;
            width: 60px; height: 30px;
            --light: #d8dbe0;
            --dark: #1a6b3a;
        }
        .switch-label {
            position: absolute;
            width: 100%; height: 30px;
            background-color: var(--dark);
            border-radius: 15px;
            cursor: pointer;
            border: 2px solid var(--dark);
        }
        .checkbox { position: absolute; display: none; }
        .slider {
            position: absolute;
            width: 100%; height: 100%;
            border-radius: 15px;
            transition: 0.3s;
        }
        .checkbox:checked ~ .slider { background-color: var(--light); }
        .slider::before {
            content: "";
            position: absolute;
            top: 4px; left: 5px;
            width: 16px; height: 16px;
            border-radius: 50%;
            box-shadow: inset 7px -3px 0px 0px var(--light);
            background-color: var(--dark);
            transition: 0.3s;
        }
        .checkbox:checked ~ .slider::before {
            transform: translateX(30px);
            background-color: #f0c040;
            box-shadow: none;
        }
        .toggle-label { font-size: 12px; color: var(--text-secondary); }

        /* ── LOADING SPINNER OVERLAY ── */
        #loading-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 16px;
        }
        #loading-overlay.show { display: flex; }
        .loading-box {
            background: var(--bg-card);
            border-radius: 16px;
            padding: 2rem 2.5rem;
            display: flex; flex-direction: column;
            align-items: center; gap: 16px;
            min-width: 180px;
        }
        .loading-text { font-size: 14px; color: var(--text-secondary); }

        /* Spinner */
        .spinner { position: relative; width: 36px; height: 36px; }
        .spinner div {
            position: absolute;
            width: 15%; height: 35%;
            background: var(--bmh-green);
            left: 42.5%; top: 32.5%;
            border-radius: 3px;
            transform: rotate(calc(var(--rotation) * 1deg)) translate(0, calc(var(--translation) * 1%));
            animation: spinner-fzua35 1s calc(var(--delay) * 0.1s) infinite ease;
        }
        [data-theme="dark"] .spinner div { background: var(--bmh-gold); }
        .spinner div:nth-child(1)  { --delay:1;  --rotation:36;  --translation:150; }
        .spinner div:nth-child(2)  { --delay:2;  --rotation:72;  --translation:150; }
        .spinner div:nth-child(3)  { --delay:3;  --rotation:108; --translation:150; }
        .spinner div:nth-child(4)  { --delay:4;  --rotation:144; --translation:150; }
        .spinner div:nth-child(5)  { --delay:5;  --rotation:180; --translation:150; }
        .spinner div:nth-child(6)  { --delay:6;  --rotation:216; --translation:150; }
        .spinner div:nth-child(7)  { --delay:7;  --rotation:252; --translation:150; }
        .spinner div:nth-child(8)  { --delay:8;  --rotation:288; --translation:150; }
        .spinner div:nth-child(9)  { --delay:9;  --rotation:324; --translation:150; }
        .spinner div:nth-child(10) { --delay:10; --rotation:360; --translation:150; }

        @keyframes spinner-fzua35 {
            0%,10%,20%,30%,50%,60%,70%,80%,90%,100% {
                transform: rotate(calc(var(--rotation)*1deg)) translate(0,calc(var(--translation)*1%));
            }
            50% {
                transform: rotate(calc(var(--rotation)*1deg)) translate(0,calc(var(--translation)*1.5%));
            }
        }

        /* ── NOTIF BELL ── */
        .notif-badge {
            position: absolute; top: -4px; right: -4px;
            background: #dc3545; color: #fff;
            border-radius: 50%; width: 17px; height: 17px;
            font-size: 10px; display: flex; align-items: center; justify-content: center;
            font-weight: 600;
        }

        /* ── AUTOCOMPLETE ── */
        .autocomplete-list {
            position: absolute; z-index: 1000;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .autocomplete-item {
            padding: 8px 12px;
            cursor: pointer;
            font-size: 13px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }
        .autocomplete-item:hover { background: rgba(26,107,58,0.1); }
        .autocomplete-item:last-child { border-bottom: none; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            #sidebar.open { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* ── MISC ── */
        .btn-bmh-green { background: var(--bmh-green); color: #fff; border: none; }
        .btn-bmh-green:hover { background: var(--bmh-green-dark); color: #fff; }
        .btn-bmh-gold  { background: var(--bmh-gold); color: #333; border: none; font-weight: 600; }
        .btn-bmh-gold:hover { background: var(--bmh-gold-dark); color: #222; }
        .text-bmh-green { color: var(--bmh-green) !important; }
        .text-bmh-gold  { color: var(--bmh-gold-dark) !important; }
    </style>
</head>
<body>

{{-- ── LOADING OVERLAY ── --}}
<div id="loading-overlay">
    <div class="loading-box">
        <div class="spinner">
            <div></div><div></div><div></div><div></div><div></div>
            <div></div><div></div><div></div><div></div><div></div>
        </div>
        <span class="loading-text">Memproses...</span>
    </div>
</div>

{{-- ── SIDEBAR ── --}}
<div id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-logo">B</div>
        <div>
            <div class="sidebar-brand-text">Baitul Maal</div>
            <div class="sidebar-brand-sub">Hidayatullah Kaltim</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>

        @if(auth()->user()->isPimpinan())
            <a href="{{ route('dashboard.pimpinan') }}"
               class="sidebar-link {{ request()->routeIs('dashboard.pimpinan') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('pimpinan.validasi.index') }}"
               class="sidebar-link {{ request()->routeIs('pimpinan.validasi.*') ? 'active' : '' }}">
                <i class="bi bi-patch-check"></i> Validasi Donasi
                @php $pendingCount = \App\Models\Donasi::where('validasi','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="badge ms-auto" style="background:var(--bmh-gold);color:#333;font-size:10px;">{{ $pendingCount }}</span>
                @endif
            </a>
        @else
            <a href="{{ route('dashboard.marketing') }}"
               class="sidebar-link {{ request()->routeIs('dashboard.marketing') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        @endif

        <a href="{{ route('donasi.create') }}"
           class="sidebar-link {{ request()->routeIs('donasi.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i> Input Donasi
        </a>

        <a href="{{ route('donasi.riwayat') }}"
           class="sidebar-link {{ request()->routeIs('donasi.riwayat') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Riwayat Transaksi
        </a>

        <a href="{{ route('donatur.index') }}"
           class="sidebar-link {{ request()->routeIs('donatur.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Daftar Donatur
        </a>

        <div class="nav-section-label mt-2">Akun</div>
        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf
            <a href="#" class="sidebar-link" onclick="document.getElementById('logout-form').submit()">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </a>
        </form>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--bmh-gold);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:var(--bmh-green);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div style="color:#fff;font-size:13px;font-weight:600;">{{ auth()->user()->name }}</div>
                <div style="color:rgba(255,255,255,0.55);font-size:10px;">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ── --}}
<div id="main-content">

    {{-- Navbar --}}
    <div id="navbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" id="sidebar-toggle" style="color:var(--text-primary);border:none;background:none;">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="navbar-title">{{ $title ?? 'Dashboard' }}</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            {{-- Dark mode toggle --}}
            <div class="d-flex align-items-center gap-2">
                <span class="toggle-label d-none d-sm-inline">
                    <i class="bi bi-sun" id="theme-icon"></i>
                </span>
                <div class="toggle-switch">
                    <input type="checkbox" class="checkbox" id="darkToggle">
                    <label class="switch-label" for="darkToggle">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            {{-- Notifikasi --}}
            <div class="dropdown">
                <button class="btn btn-sm position-relative" style="color:var(--text-primary);background:none;border:none;" data-bs-toggle="dropdown">
                    <i class="bi bi-bell fs-5"></i>
                    @php
                        $notifCount = \App\Models\Notification::where('user_id', auth()->id())
                            ->where('dibaca', false)->count();
                    @endphp
                    @if($notifCount > 0)
                        <span class="notif-badge">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:320px;background:var(--bg-card);border-color:var(--border-color);padding-bottom: 0;">
                    <li class="px-3 py-2 d-flex justify-content-between align-items-center border-bottom" style="border-color:var(--border-color)!important;">
                        <span style="font-weight:600;font-size:14px;color:var(--text-primary);">Notifikasi</span>
                        @if($notifCount > 0)
                            <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm" style="font-size:11px;color:var(--bmh-green);background:none;border:none;padding:0;">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif
                    </li>

                    @php
                        $notifs = \App\Models\Notification::where('user_id', auth()->id())
                            ->latest()->take(6)->get();
                    @endphp

                    @forelse($notifs as $notif)
                        <li style="position: relative;">
                            <a href="{{ route('notifikasi.baca', $notif->id) }}"
                               class="dropdown-item py-2 px-3"
                               style="background:{{ $notif->dibaca ? 'transparent' : 'rgba(26,107,58,0.07)' }};color:var(--text-primary); padding-right: 45px;">
                                <div style="font-size:13px;font-weight:{{ $notif->dibaca ? '400' : '600' }};">{{ $notif->judul }}</div>
                                <div style="font-size:11px;color:var(--text-secondary);margin-top:2px;">{{ Str::limit($notif->pesan, 60) }}</div>
                                <div style="font-size:10px;color:var(--text-secondary);margin-top:2px;">{{ $notif->created_at->diffForHumans() }}</div>
                            </a>

                            <form action="{{ route('notifikasi.hapus', $notif->id) }}" method="POST" 
                                  style="position: absolute; right: 10px; top: 10px; z-index: 5;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none; border:none; color:var(--text-secondary); font-size:18px; line-height:1; padding:0; cursor:pointer;" title="Hapus">&times;</button>
                            </form>
                        </li>
                    @empty
                        <li class="px-3 py-3 text-center" style="font-size:13px;color:var(--text-secondary);">Tidak ada notifikasi</li>
                    @endforelse

                    @if($notifs->count() > 0)
                        <li><hr class="dropdown-divider" style="margin: 0; border-color:var(--border-color);"></li>
                        <li>
                            <form method="POST" action="{{ route('notifikasi.hapus-semua') }}" onsubmit="return confirm('Hapus semua notifikasi yang sudah dibaca?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dropdown-item py-2 text-center" style="font-size:12px; color: #dc3545; font-weight: 500;">
                                    <i class="bi bi-trash3 me-1"></i> Hapus Notifikasi Dibaca
                                </button>
                            </form>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    {{-- Flash messages --}}
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <div class="page-content">
        @yield('content')
    </div>

    <footer class="text-center py-3" style="font-size:11px;color:var(--text-secondary);border-top:1px solid var(--border-color);">
        &copy; {{ date('Y') }} Baitul Maal Hidayatullah Kaltim
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ── DARK MODE ──
    const html       = document.documentElement;
    const toggle     = document.getElementById('darkToggle');
    const themeIcon  = document.getElementById('theme-icon');

    const saved = localStorage.getItem('bmh-theme') || 'light';
    applyTheme(saved);

    toggle.addEventListener('change', () => {
        applyTheme(toggle.checked ? 'dark' : 'light');
    });

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('bmh-theme', theme);
        toggle.checked = (theme === 'dark');
        if (themeIcon) {
            themeIcon.className = theme === 'dark' ? 'bi bi-moon-stars' : 'bi bi-sun';
        }
    }

    // ── LOADING OVERLAY ──
    const overlay = document.getElementById('loading-overlay');

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function () {
            if (!this.id?.includes('logout') && !this.action?.includes('baca-semua')) {
                showLoading();
            }
        });
    });

    document.querySelectorAll('a.sidebar-link').forEach(link => {
        link.addEventListener('click', function (e) {
            if (!this.getAttribute('href').startsWith('#') && !e.ctrlKey) {
                showLoading();
            }
        });
    });

    function showLoading(text = 'Memproses...') {
        overlay.querySelector('.loading-text').textContent = text;
        overlay.classList.add('show');
    }
    function hideLoading() {
        overlay.classList.remove('show');
    }
    window.addEventListener('pageshow', hideLoading);

    // ── SIDEBAR MOBILE ──
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar       = document.getElementById('sidebar');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }
</script>

@stack('scripts')
</body>
</html>