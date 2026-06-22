@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-label', 'Dashboard')

@push('styles')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .page-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-icon {
        width: 44px; height: 44px;
        background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; color: white;
    }

    .page-title {
        font-size: 22px;
        font-weight: 700;
        color: #1A1A2E;
    }

    .page-header-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .filter-select {
        padding: 8px 14px;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        color: #6B7280;
        background: white;
        cursor: pointer;
        outline: none;
    }

    /* ===== DARK CARD ===== */
    .dark-main-card {
        background: linear-gradient(145deg, #1E2050, #2A2D6E, #1A1A3E);
        border-radius: 20px;
        padding: 24px;
        color: white;
    }

    /* ===== TOP ROW ===== */
    .top-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .clock-card {
        background: rgba(255,255,255,0.08);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .clock-icon {
        width: 48px; height: 48px;
        background: #5B4FCF;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .clock-info .date { font-size: 11px; color: #A0A3C0; margin-bottom: 2px; }
    .clock-info .time { font-size: 28px; font-weight: 700; letter-spacing: 2px; color: white; }

    .stat-card {
        background: rgba(255,255,255,0.08);
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 44px; height: 44px;
        background: rgba(255,255,255,0.12);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-info .label { font-size: 11px; color: #A0A3C0; margin-bottom: 4px; }
    .stat-info .value { font-size: 28px; font-weight: 700; color: white; }
    .badge-up { font-size: 12px; color: #4CD9C0; font-weight: 600; }

    /* ===== BOTTOM ROW ===== */
    .bottom-row {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 16px;
    }

    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
    }

    .chart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .chart-title { font-size: 15px; font-weight: 700; color: #1A1A2E; }

    .chart-legend {
        display: flex;
        gap: 14px;
        font-size: 12px;
        color: #6B7280;
        align-items: center;
    }

    .legend-dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 4px;
    }

    .btn-view-report {
        font-size: 12px;
        color: #5B4FCF;
        border: 1px solid #E5E7EB;
        background: white;
        padding: 5px 12px;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        font-weight: 500;
    }

    /* AI card */
    .ai-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    .ai-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 4px;
    }

    .ai-title { font-size: 15px; font-weight: 700; color: #1A1A2E; }
    .ai-subtitle { font-size: 11px; color: #9CA3AF; margin-bottom: 10px; }

    .ai-items-scroll {
        max-height: 180px;
        overflow-y: auto;
        margin-bottom: 10px;
        padding-right: 4px;
    }

    .ai-items-scroll::-webkit-scrollbar { width: 4px; }
    .ai-items-scroll::-webkit-scrollbar-track { background: #F3F4F6; border-radius: 4px; }
    .ai-items-scroll::-webkit-scrollbar-thumb { background: #C4C8D4; border-radius: 4px; }

    .ai-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        color: #374151;
        font-weight: 500;
        margin-bottom: 6px;
        padding-bottom: 6px;
        border-bottom: 1px solid #F9FAFB;
    }

    .ai-item:last-child { border-bottom: none; margin-bottom: 0; }

    .ai-item .menu-name { display: flex; align-items: center; gap: 6px; }
    .ai-item .menu-name::before { content: '•'; color: #5B4FCF; font-size: 14px; }
    .ai-item .menu-qty { color: #5B4FCF; font-weight: 700; }

    .ai-accuracy {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 10px;
        border-top: 1px solid #F3F4F6;
    }

    .accuracy-label { font-size: 13px; font-weight: 700; color: #1A1A2E; }

    .accuracy-circle {
        width: 50px; height: 50px;
        border-radius: 50%;
        background: conic-gradient(#4CD9C0 0% {{ $prediksi->akurasi }}%, #E5E7EB {{ $prediksi->akurasi }}% 100%);
        display: flex; align-items: center; justify-content: center;
        position: relative;
    }

    .accuracy-circle::after {
        content: '';
        width: 36px; height: 36px;
        background: white;
        border-radius: 50%;
        position: absolute;
    }

    .accuracy-text {
        position: relative;
        z-index: 1;
        font-size: 11px;
        font-weight: 700;
        color: #1A1A2E;
    }

    .ai-robot {
        position: absolute;
        bottom: 14px; right: 14px;
        font-size: 36px;
        opacity: 0.08;
    }

    /* ===== CAUTION ===== */
    .caution-wrapper {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin-top: 20px;
    }

    .caution-title { font-size: 16px; font-weight: 700; color: #1A1A2E; margin-bottom: 14px; }

    .caution-body { display: flex; align-items: center; gap: 16px; }

    .caution-icon {
        width: 42px; height: 42px;
        background: #EF4444;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; color: white;
        flex-shrink: 0;
    }

    .caution-items { display: flex; flex: 1; flex-wrap: wrap; gap: 8px; }

    .caution-item {
        flex: 1;
        min-width: 140px;
        padding: 0 16px;
        border-right: 1px solid #F3F4F6;
    }

    .caution-item:last-child { border-right: none; }
    .caution-item .name { font-size: 14px; font-weight: 600; color: #1A1A2E; margin-bottom: 3px; }
    .caution-item .desc { font-size: 12px; color: #9CA3AF; }

    .no-caution {
        font-size: 13px;
        color: #22C55E;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 0;
    }
</style>
@endpush

@section('content')

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon"><i class="bi bi-house-fill"></i></div>
        <span class="page-title">Dashboard</span>
    </div>
    <div class="page-header-right">
        <form method="GET" action="{{ route('dashboard') }}">
            <select class="filter-select" name="filter" onchange="this.form.submit()">
                <option value="this_week"  {{ $filter == 'this_week'  ? 'selected' : '' }}>This Week</option>
                <option value="this_month" {{ $filter == 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="last_month" {{ $filter == 'last_month' ? 'selected' : '' }}>Last Month</option>
            </select>
        </form>
        <a href="{{ route('reports.index') }}" class="btn-primary-custom">
            <i class="bi bi-cloud-download"></i> Download Reports
        </a>
    </div>
</div>

<!-- MAIN DARK CARD -->
<div class="dark-main-card">

    <!-- TOP ROW -->
    <div class="top-row">
        <div class="clock-card">
            <div class="clock-icon"><i class="bi bi-clock-fill"></i></div>
            <div class="clock-info">
                <div class="date" id="currentDate"></div>
                <div class="time" id="currentTime">--:--</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <div class="stat-info">
                <div class="label">Total Stock</div>
                <div class="value">{{ $totalStock }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-info">
                <div class="label">Total Orders
                    @if($filter == 'this_week') Minggu Ini
                    @elseif($filter == 'this_month') Bulan Ini
                    @else Bulan Lalu @endif
                </div>
                <div class="value">{{ $totalOrders }}</div>
            </div>
        </div>
    </div>

    <!-- BOTTOM ROW -->
    <div class="bottom-row">

        <!-- Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <span class="chart-title">Stock Charts</span>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="chart-legend">
                        <span><span class="legend-dot" style="background:#4CD9C0"></span>IN</span>
                        <span><span class="legend-dot" style="background:#5B4FCF"></span>OUT</span>
                    </div>
                    <a href="{{ route('reports.index') }}" class="btn-view-report">View Reports</a>
                </div>
            </div>
            <canvas id="stockChart" height="120"></canvas>
        </div>

        <!-- AI Prediction -->
        <div class="ai-card">
            <div class="ai-header">
                <span class="ai-title">Ai Prediction</span>
                <span style="font-size:20px;">⭐</span>
            </div>
            <div class="ai-subtitle">Tomorrow's Stock Recommendation</div>

            <div class="ai-items-scroll">
                @foreach($prediksi->items as $item)
                <div class="ai-item">
                    <span class="menu-name">{{ $item->nama }}</span>
                    <span class="menu-qty">{{ $item->jumlah }}</span>
                </div>
                @endforeach
            </div>

            <div class="ai-accuracy">
                <div class="accuracy-label">Akurasi<br>Model</div>
                <div class="accuracy-circle">
                    <span class="accuracy-text">{{ $prediksi->akurasi }}%</span>
                </div>
            </div>

            <div class="ai-robot">🤖</div>
        </div>

    </div>
</div>

<!-- CAUTION -->
<div class="caution-wrapper">
    <div class="caution-title">Caution</div>
    @if($cautions->count() > 0)
    <div class="caution-body">
        <div class="caution-icon"><i class="bi bi-exclamation-lg"></i></div>
        <div class="caution-items">
            @foreach($cautions as $item)
            <div class="caution-item">
                <div class="name">{{ $item->nama_menu }}</div>
                <div class="desc">Segera Habis ({{ $item->stok }} tersisa, min {{ $item->stok_minimum }})</div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="no-caution">
        <i class="bi bi-check-circle-fill"></i> Semua stok dalam kondisi aman!
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ===== LIVE CLOCK =====
    function updateClock() {
        const now    = new Date();
        const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli',
                        'Agustus','September','Oktober','November','Desember'];
        document.getElementById('currentDate').textContent =
            `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        document.getElementById('currentTime').textContent =
            `${String(now.getHours()).padStart(2,'0')} : ${String(now.getMinutes()).padStart(2,'0')}`;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ===== CHART =====
    const chartData = @json($chartData);
    const labels    = chartData.map(d => d.label);
    const inData    = chartData.map(d => d.in);
    const outData   = chartData.map(d => d.out);

    const ctx = document.getElementById('stockChart').getContext('2d');

    const gradientIn = ctx.createLinearGradient(0, 0, 0, 200);
    gradientIn.addColorStop(0, 'rgba(76, 217, 192, 0.3)');
    gradientIn.addColorStop(1, 'rgba(76, 217, 192, 0)');

    const gradientOut = ctx.createLinearGradient(0, 0, 0, 200);
    gradientOut.addColorStop(0, 'rgba(91, 79, 207, 0.3)');
    gradientOut.addColorStop(1, 'rgba(91, 79, 207, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'IN',
                    data: inData,
                    borderColor: '#4CD9C0',
                    backgroundColor: gradientIn,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointBackgroundColor: '#4CD9C0',
                },
                {
                    label: 'OUT',
                    data: outData,
                    borderColor: '#5B4FCF',
                    backgroundColor: gradientOut,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointBackgroundColor: '#5B4FCF',
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#9CA3AF' } },
                y: { grid: { color: '#F3F4F6' }, ticks: { font: { size: 11 }, color: '#9CA3AF' }, beginAtZero: true }
            }
        }
    });
</script>
@endpush