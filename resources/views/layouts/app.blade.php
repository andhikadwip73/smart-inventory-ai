<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Inventory AI - @yield('title', 'Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #5B4FCF;
            --primary-light: #7B6FE0;
            --sidebar-bg: #FFFFFF;
            --body-bg: #F4F5FA;
            --text-muted: #8A8FA8;
            --danger: #EF4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--body-bg);
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 200px;
            min-height: 100vh;
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            border-right: 1px solid #EAEAEA;
        }

        .sidebar-menu-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.08em;
            padding: 0 20px;
            margin-bottom: 8px;
            margin-top: 16px;
            text-transform: uppercase;
        }

        .sidebar-nav { list-style: none; flex: 1; }

        .sidebar-nav li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            margin: 2px 10px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-nav li a:hover {
            background-color: #F0EEFF;
            color: var(--primary);
        }

        .sidebar-nav li a.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(91, 79, 207, 0.35);
        }

        .sidebar-nav li a .nav-icon {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        .sidebar-bottom { padding: 16px 10px; }

        .sidebar-bottom form button {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 13.5px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
        }

        .sidebar-bottom form button:hover {
            background-color: #FEE2E2;
            color: var(--danger);
        }

        /* ===== MAIN ===== */
        .main-wrapper {
            margin-left: 200px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background-color: #1A1A2E;
            padding: 10px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar-title {
            color: #A0A3B1;
            font-size: 13px;
            font-weight: 400;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Balance */
        .topbar-balance {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-right: 20px;
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .bell-btn {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #FFFFFF;
            font-size: 16px;
            cursor: pointer;
            border: none;
            position: relative;
            transition: all 0.2s;
        }

        .bell-btn:hover { background: rgba(255,255,255,0.15); }

        .bell-badge {
            position: absolute;
            top: 4px; right: 4px;
            width: 8px; height: 8px;
            background: #EF4444;
            border-radius: 50%;
            border: 1.5px solid #1A1A2E;
        }

        .balance-info { text-align: right; }
        .balance-info .bal-label { font-size: 10px; color: #A0A3B1; }
        .balance-info .bal-amount {
            font-size: 13px;
            font-weight: 700;
            color: #22C55E;
        }

        /* User */
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .user-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
            color: white;
            font-weight: 700;
        }

        .user-greeting {
            font-size: 13px;
            color: #FFFFFF;
            font-weight: 500;
        }

        .user-greeting span { color: #A0A3B1; }

        /* ===== PAGE CONTENT ===== */
        .page-content {
            padding: 24px 28px;
            flex: 1;
        }

        /* ===== UTILITIES ===== */
        .btn-primary-custom {
            background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(91, 79, 207, 0.4);
            color: white;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-menu-label">Menu</div>

    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill nav-icon"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('orders.index') }}"
               class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt nav-icon"></i> Input Orders
            </a>
        </li>
        <li>
            <a href="{{ route('stock.index') }}"
               class="{{ request()->routeIs('stock.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam nav-icon"></i> Stock
            </a>
        </li>
        <li>
            <a href="{{ route('reports.index') }}"
               class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line nav-icon"></i> Reports
            </a>
        </li>
    </ul>

    <div class="sidebar-bottom">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-left nav-icon"></i> Logout
            </button>
        </form>
    </div>
</aside>

<!-- MAIN WRAPPER -->
<div class="main-wrapper">

    <!-- TOPBAR -->
    <header class="topbar">
        <span class="topbar-title">@yield('page-label', 'Dashboard')</span>

        <div class="topbar-right">

            <!-- Balance + Bell -->
            <div class="topbar-balance">
                <button class="bell-btn">
                    <i class="bi bi-bell"></i>
                    @php
                        $cautionCount = \App\Models\Menu::whereColumn('stok', '<', 'stok_minimum')->count();
                    @endphp
                    @if($cautionCount > 0)
                        <span class="bell-badge"></span>
                    @endif
                </button>
                <div class="balance-info">
                    <div class="bal-label">Total Pendapatan</div>
                    <div class="bal-amount">
                        Rp {{ number_format(\App\Models\Penjualan::sum('total_harga'), 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- User -->
            <div class="topbar-user">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <span class="user-greeting">
                    <span>Hi,</span> {{ auth()->user()->name ?? 'User' }}
                </span>
            </div>

        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page-content">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>