@extends('layouts.app')

@section('title', 'Reports')
@section('page-label', 'Reports')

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

    /* ===== STAT CARDS ===== */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: linear-gradient(145deg, #1E2050, #2A2D6E);
        border-radius: 16px;
        padding: 20px;
        color: white;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-card .icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-card .icon.purple { background: rgba(91,79,207,0.4); }
    .stat-card .icon.teal   { background: rgba(76,217,192,0.3); }
    .stat-card .icon.yellow { background: rgba(251,191,36,0.3); }

    .stat-card .info .label {
        font-size: 11px;
        color: rgba(255,255,255,0.5);
        margin-bottom: 4px;
    }

    .stat-card .info .value {
        font-size: 22px;
        font-weight: 800;
        color: white;
        word-break: break-word;
    }

    .stat-card .info .sub {
        font-size: 11px;
        color: #4CD9C0;
        margin-top: 2px;
    }

    /* ===== MAIN LAYOUT ===== */
    .reports-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        align-items: start;
    }

    /* ===== CHART ===== */
    .chart-card {
        background: white;
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .chart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .chart-title {
        font-size: 15px;
        font-weight: 700;
        color: #1A1A2E;
    }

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

    /* ===== HISTORY TABLE ===== */
    .history-card {
        background: white;
        border-radius: 18px;
        padding: 22px;
    }

    .history-title {
        font-size: 15px;
        font-weight: 700;
        color: #1A1A2E;
        margin-bottom: 16px;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .history-table th {
        background: #F9FAFB;
        padding: 11px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #6B7280;
        text-align: left;
        border-bottom: 1px solid #F3F4F6;
    }

    .history-table th:first-child { border-radius: 8px 0 0 8px; }
    .history-table th:last-child  { border-radius: 0 8px 8px 0; }

    .history-table td {
        padding: 11px 14px;
        font-size: 13px;
        color: #374151;
        border-bottom: 1px solid #F9FAFB;
    }

    .history-table tr:last-child td { border-bottom: none; }
    .history-table tbody tr:hover   { background: #F9FAFB; }

    .badge-completed {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background: #DCFCE7;
        color: #16A34A;
        white-space: nowrap;
    }

    .badge-pending {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        background: #FEF9C3;
        color: #D97706;
        white-space: nowrap;
    }

    /* ===== RIGHT PANEL ===== */
    .right-panel {
        display: flex;
        flex-direction: column;
        gap: 20px;
        position: sticky;
        top: 80px;
    }

    /* Menu Terlaris */
    .terlaris-card {
        background: linear-gradient(145deg, #1E2050, #2A2D6E);
        border-radius: 18px;
        padding: 20px;
        color: white;
    }

    .terlaris-title {
        font-size: 14px;
        font-weight: 700;
        color: white;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .terlaris-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
    }

    .terlaris-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .terlaris-rank {
        width: 28px; height: 28px;
        border-radius: 8px;
        background: rgba(255,255,255,0.1);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: rgba(255,255,255,0.6);
        flex-shrink: 0;
    }

    .terlaris-rank.top { background: #5B4FCF; color: white; }

    .terlaris-img {
        font-size: 24px;
        flex-shrink: 0;
    }

    .terlaris-info { flex: 1; min-width: 0; }

    .terlaris-info .nama {
        font-size: 12.5px;
        font-weight: 600;
        color: white;
        margin-bottom: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .terlaris-info .terjual {
        font-size: 11px;
        color: rgba(255,255,255,0.4);
    }

    .terlaris-bar-wrap { width: 50px; flex-shrink: 0; }

    .terlaris-bar {
        height: 5px;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    .terlaris-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #5B4FCF, #4CD9C0);
        border-radius: 10px;
    }

    /* Akurasi AI Card */
    .ai-card {
        background: white;
        border-radius: 18px;
        padding: 20px;
    }

    .ai-title {
        font-size: 14px;
        font-weight: 700;
        color: #1A1A2E;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ai-accuracy-big {
        text-align: center;
        padding: 12px 0;
    }

    .accuracy-ring {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: conic-gradient(#4CD9C0 0% 89%, #F3F4F6 89% 100%);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 10px;
        position: relative;
    }

    .accuracy-ring::after {
        content: '';
        width: 58px; height: 58px;
        background: white;
        border-radius: 50%;
        position: absolute;
    }

    .accuracy-ring-text {
        position: relative;
        z-index: 1;
        font-size: 16px;
        font-weight: 800;
        color: #1A1A2E;
    }

    .accuracy-label {
        font-size: 11.5px;
        color: #9CA3AF;
    }

    .btn-download {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #5B4FCF, #7B6FE0);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
        margin-top: 14px;
    }

    .btn-download:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(91,79,207,0.35);
        color: white;
    }
</style>
@endpush

@section('content')

<!-- HEADER -->
<div class="page-header">
    <div class="page-header-left">
        <div class="page-icon"><i class="bi bi-bar-chart-line"></i></div>
        <span class="page-title">Reports</span>
    </div>
    <a href="#" class="btn-primary-custom" onclick="window.print()">
        <i class="bi bi-cloud-download"></i> Download Reports
    </a>
</div>

<!-- STAT CARDS -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="icon purple"><i class="bi bi-currency-dollar"></i></div>
        <div class="info">
            <div class="label">Pendapatan Bulan Ini</div>
            <div class="value">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
            <div class="sub">↑ 12% dari bulan lalu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon teal"><i class="bi bi-receipt"></i></div>
        <div class="info">
            <div class="label">Total Order Bulan Ini</div>
            <div class="value">{{ $totalOrderBulanIni }}</div>
            <div class="sub">↑ 7% dari bulan lalu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon yellow"><i class="bi bi-star-fill"></i></div>
        <div class="info">
            <div class="label">Menu Terlaris</div>
            <div class="value">{{ $menuTerlarisTop ? $menuTerlarisTop->menu->nama_menu : '-' }}</div>
            <div class="sub">{{ $menuTerlarisTop ? $menuTerlarisTop->total_terjual . ' terjual' : '' }}</div>
        </div>
    </div>
</div>

<!-- MAIN LAYOUT -->
<div class="reports-layout">

    <!-- LEFT -->
    <div>
        <!-- Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <span class="chart-title">Grafik Penjualan Mingguan</span>
                <div class="chart-legend">
                    <span><span class="legend-dot" style="background:#5B4FCF"></span>Pendapatan</span>
                    <span><span class="legend-dot" style="background:#4CD9C0"></span>Order</span>
                </div>
            </div>
            <canvas id="revenueChart" height="110"></canvas>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="history-card">
            <div class="history-title">Riwayat Transaksi</div>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualans as $p)
                    <tr>
                        <td><strong>#{{ $p->id }}</strong></td>
                        <td>{{ $p->menu->nama_menu ?? '-' }}</td>
                        <td>{{ $p->jumlah }}</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge-{{ $p->status }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#9CA3AF;padding:20px;">
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">

        <!-- Menu Terlaris -->
        <div class="terlaris-card">
            <div class="terlaris-title">
                <i class="bi bi-trophy-fill" style="color:#FBD024"></i>
                Menu Terlaris
            </div>

            @forelse($menuTerlaris as $i => $item)
            <div class="terlaris-item">
                <div class="terlaris-rank {{ $i === 0 ? 'top' : '' }}">#{{ $i + 1 }}</div>
                <div class="terlaris-img">
                    {{ strtolower($item->menu->kategori ?? '') == 'makanan' ? '🍗' : '🧋' }}
                </div>
                <div class="terlaris-info">
                    <div class="nama">{{ $item->menu->nama_menu ?? '-' }}</div>
                    <div class="terjual">{{ $item->total_terjual }} terjual</div>
                </div>
                <div class="terlaris-bar-wrap">
                    <div class="terlaris-bar">
                        @php
                            $maxTerjual = $menuTerlaris->max('total_terjual');
                            $width = $maxTerjual > 0 ? ($item->total_terjual / $maxTerjual) * 100 : 0;
                        @endphp
                        <div class="terlaris-bar-fill" style="width:{{ $width }}%"></div>
                    </div>
                </div>
            </div>
            @empty
            <div style="color:rgba(255,255,255,0.4);font-size:13px;text-align:center;padding:16px 0;">
                Belum ada data
            </div>
            @endforelse
        </div>

        <!-- Akurasi AI -->
        <div class="ai-card">
            <div class="ai-title">
                <i class="bi bi-robot" style="color:#5B4FCF"></i>
                Akurasi Model AI
            </div>
            <div class="ai-accuracy-big">
                <div class="accuracy-ring">
                    <span class="accuracy-ring-text">89%</span>
                </div>
                <div class="accuracy-label">Tingkat akurasi prediksi stok</div>
            </div>
            <a href="{{ route('stock.index') }}" class="btn-download">
                <i class="bi bi-box-seam"></i> Lihat Rekomendasi Stok
            </a>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartLabels     = @json($chartLabels);
    const chartPendapatan = @json($chartPendapatan);
    const chartOrder      = @json($chartOrder);

    const ctx = document.getElementById('revenueChart').getContext('2d');

    const gradientRevenue = ctx.createLinearGradient(0, 0, 0, 200);
    gradientRevenue.addColorStop(0, 'rgba(91, 79, 207, 0.3)');
    gradientRevenue.addColorStop(1, 'rgba(91, 79, 207, 0)');

    const gradientOrder = ctx.createLinearGradient(0, 0, 0, 200);
    gradientOrder.addColorStop(0, 'rgba(76, 217, 192, 0.3)');
    gradientOrder.addColorStop(1, 'rgba(76, 217, 192, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: 'Pendapatan',
                    data: chartPendapatan,
                    borderColor: '#5B4FCF',
                    backgroundColor: gradientRevenue,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointBackgroundColor: '#5B4FCF',
                },
                {
                    label: 'Order',
                    data: chartOrder,
                    borderColor: '#4CD9C0',
                    backgroundColor: gradientOrder,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointBackgroundColor: '#4CD9C0',
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 }, color: '#9CA3AF' } },
                y: { grid: { color: '#F9FAFB' }, ticks: { font: { size: 11 }, color: '#9CA3AF' } }
            }
        }
    });
</script>
@endpush