<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warung Sembako Ahmad')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }

        /* ── Sidebar ── */
        .sidebar {
            min-height: 100vh; background: #1a2035; color: #fff;
            width: 240px; position: fixed; top: 0; left: 0; z-index: 1050;
            transition: transform 0.28s cubic-bezier(.4,0,.2,1);
            display: flex; flex-direction: column;
        }
        .sidebar .brand { padding: 16px 20px 12px; border-bottom: 1px solid rgba(255,255,255,0.08); font-size: 0.95rem; font-weight: 700; flex-shrink: 0; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 9px 20px; display: flex; align-items: center; gap: 10px; transition: all 0.15s; font-size: 0.875rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }
        .sidebar .nav-link i { font-size: 1rem; width: 18px; }
        .sidebar .nav-section { padding: 10px 20px 4px; font-size: 0.68rem; text-transform: uppercase; letter-spacing: .08em; color: rgba(255,255,255,0.35); }
        .sidebar-body { flex: 1; overflow-y: auto; padding-bottom: 80px; }
        .sidebar-footer { border-top: 1px solid rgba(255,255,255,0.08); flex-shrink: 0; }

        /* ── Main Content ── */
        .main-content { margin-left: 240px; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 10px 24px; position: sticky; top: 0; z-index: 999; }
        .content-area { padding: 22px 24px; }

        /* ── Cards ── */
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.07); border-radius: 10px; }
        .stat-card { border-left: 4px solid; }
        .stat-card.blue   { border-left-color: #0d6efd; }
        .stat-card.green  { border-left-color: #198754; }
        .stat-card.orange { border-left-color: #fd7e14; }
        .stat-card.red    { border-left-color: #dc3545; }

        /* ── Notifikasi bell ── */
        .notif-bell { position: relative; cursor: pointer; }
        .notif-badge { position: absolute; top: -4px; right: -6px; background: #dc3545;
            color: #fff; border-radius: 50%; font-size: 0.65rem; font-weight: 700;
            min-width: 18px; height: 18px; display: flex; align-items: center;
            justify-content: center; padding: 0 3px; }
        .notif-dropdown { width: 300px; max-height: 360px; overflow-y: auto; }

        /* ── Sidebar overlay (mobile) ── */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.45); z-index: 1049;
        }
        .sidebar-overlay.show { display: block; }

        /* ── Mobile & Tablet ── */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.sidebar-open { transform: translateX(0); }
            .main-content { margin-left: 0 !important; }
            .topbar { padding: 10px 16px; }
            .content-area { padding: 14px 12px; }
            .notif-dropdown { width: 260px; }
        }

        /* ── Print ── */
        @media print {
            .sidebar, .topbar, .no-print, .sidebar-overlay { display: none !important; }
            .main-content { margin-left: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Overlay backdrop (mobile) --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- Sidebar --}}
<div class="sidebar" id="mainSidebar">
    <div class="brand d-flex align-items-center justify-content-between">
        <span><img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:30px;height:30px;object-fit:contain;vertical-align:middle;margin-right:8px;">Warung Sembako</span>
        <button class="btn btn-link p-0 text-white-50 d-lg-none" onclick="closeSidebar()" style="font-size:1.1rem;">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <div class="sidebar-body">
        @auth
            @if(auth()->user()->isAdmin())
                <div class="nav-section">Menu Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-box-seam"></i> Kelola Produk
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-bar-chart-line"></i> Laporan
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-people"></i> Kelola Kasir
                </a>
                <div class="nav-section">Riwayat & Log</div>
                <a href="{{ route('admin.restock-logs.index') }}" class="nav-link {{ request()->routeIs('admin.restock-logs*') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-arrow-repeat"></i> Riwayat Restok
                </a>
                <div class="nav-section">Pengaturan</div>
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-shop"></i> Profil Toko
                </a>
                {{-- <a href="{{ route('admin.blackbox.index') }}" class="nav-link {{ request()->routeIs('admin.blackbox*') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-clipboard2-check"></i> Blackbox Testing
                </a> --}}
            @else
                <div class="nav-section">Menu Kasir</div>
                <a href="{{ route('kasir.dashboard') }}" class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('kasir.transactions.create') }}" class="nav-link {{ request()->routeIs('kasir.transactions.create') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-cart-plus"></i> Transaksi Baru
                </a>
                <a href="{{ route('kasir.transactions.index') }}" class="nav-link {{ request()->routeIs('kasir.transactions.index') ? 'active' : '' }}" onclick="closeSidebar()">
                    <i class="bi bi-receipt"></i> Riwayat Transaksi
                </a>
            @endif
        @endauth
    </div>
    @auth
    <div class="sidebar-footer">
        <div class="px-3 py-2">
            <small class="text-white-50 d-block" style="font-size:0.7rem;">Login sebagai</small>
            <span class="text-white fw-semibold" style="font-size:0.82rem;">{{ auth()->user()->name }}</span>
            <span class="badge ms-1 {{ auth()->user()->isAdmin() ? 'bg-primary' : 'bg-secondary' }}" style="font-size:0.65rem;">
                {{ strtoupper(auth()->user()->role) }}
            </span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
    @endauth
</div>

{{-- Main Content --}}
<div class="main-content">
    <div class="topbar d-flex align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-2">
            {{-- Hamburger (mobile/tablet) --}}
            <button class="btn btn-link p-0 d-lg-none text-dark" onclick="openSidebar()" style="font-size:1.4rem;line-height:1;">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="mb-0 fw-semibold text-dark text-truncate" style="max-width:180px;">@yield('page-title', 'Dashboard')</h6>
        </div>

        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <small class="text-muted d-none d-md-block">{{ now()->translatedFormat('l, d F Y') }}</small>

            {{-- Notifikasi Stok Menipis --}}
            @auth
            @if(isset($lowStockCount))
            <div class="dropdown">
                <div class="notif-bell" data-bs-toggle="dropdown" id="notifBell">
                    <i class="bi bi-bell fs-5 text-secondary"></i>
                    @if($lowStockCount > 0)
                        <span class="notif-badge" id="notifBadge">{{ $lowStockCount }}</span>
                    @endif
                </div>
                <ul class="dropdown-menu dropdown-menu-end notif-dropdown shadow">
                    <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-semibold small">Stok Menipis</span>
                        @if($lowStockCount > 0)
                            <span class="badge bg-danger">{{ $lowStockCount }} produk</span>
                        @endif
                    </li>
                    @forelse($lowStockItems as $item)
                        <li>
                            <div class="dropdown-item py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small fw-semibold text-truncate" style="max-width:160px;">{{ $item->name }}</span>
                                    <span class="badge bg-{{ $item->stock == 0 ? 'secondary' : 'danger' }} ms-2">
                                        {{ $item->stock }} {{ $item->unit }}
                                    </span>
                                </div>
                                <small class="text-muted">Min: {{ $item->min_stock }} {{ $item->unit }}</small>
                            </div>
                        </li>
                    @empty
                        <li class="text-center py-3 text-muted small">
                            <i class="bi bi-check-circle text-success d-block fs-4 mb-1"></i>
                            Semua stok aman!
                        </li>
                    @endforelse
                    @if($lowStockCount > 0 && auth()->user()->isAdmin())
                        <li class="border-top">
                            <a class="dropdown-item text-center small py-2 text-primary" href="{{ route('admin.products.index') }}">
                                Kelola Stok →
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
            @endif
            @endauth
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openSidebar() {
    document.getElementById('mainSidebar').classList.add('sidebar-open');
    document.getElementById('sidebarOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    document.getElementById('mainSidebar').classList.remove('sidebar-open');
    document.getElementById('sidebarOverlay').classList.remove('show');
    document.body.style.overflow = '';
}
// Tutup sidebar saat resize ke desktop
window.addEventListener('resize', function() {
    if (window.innerWidth >= 992) closeSidebar();
});
</script>

{{-- Polling notifikasi stok setiap 60 detik --}}
@auth
<script>
function pollLowStock() {
    fetch('{{ route('api.low-stock') }}', {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('notifBadge');
        const bell  = document.getElementById('notifBell');
        if (!bell) return;
        if (data.count > 0) {
            if (!badge) {
                const b = document.createElement('span');
                b.id = 'notifBadge';
                b.className = 'notif-badge';
                b.textContent = data.count;
                bell.appendChild(b);
            } else {
                badge.textContent = data.count;
            }
        } else if (badge) {
            badge.remove();
        }
    }).catch(() => {});
}
setInterval(pollLowStock, 60000);
</script>
@endauth

@stack('scripts')
</body>
</html>
