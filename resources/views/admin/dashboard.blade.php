@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('styles')
<style>
@media (max-width: 575.98px) {
    .stat-card .fs-4 { font-size: 1.3rem !important; }
    .stat-card .fs-5 { font-size: 1rem !important; }
    .stat-card .fs-2 { font-size: 1.4rem !important; }
}
</style>
@endpush

@section('content')
{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card blue p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Produk</div>
                    <div class="fs-4 fw-bold">{{ $totalProducts }}</div>
                </div>
                <i class="bi bi-box-seam fs-2 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card green p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Penjualan Hari Ini</div>
                    <div class="fs-5 fw-bold text-success">Rp {{ number_format($todaySales, 0, ',', '.') }}</div>
                </div>
                <i class="bi bi-cash-coin fs-2 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card orange p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Transaksi Hari Ini</div>
                    <div class="fs-4 fw-bold">{{ $todayTransactions }}</div>
                </div>
                <i class="bi bi-receipt fs-2 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card red p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Stok Menipis</div>
                    <div class="fs-4 fw-bold text-danger">{{ $lowStockProducts }}</div>
                </div>
                <i class="bi bi-exclamation-triangle fs-2 text-danger opacity-50"></i>
            </div>
        </div>
    </div>
</div>

{{-- Grafik + Info Bulan --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-semibold">Grafik Penjualan 7 Hari Terakhir</h6>
                <small class="text-muted">Rp</small>
            </div>
            <canvas id="salesChart" height="110"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="text-muted small mb-1">Total Penjualan</div>
                <div class="fw-bold small text-uppercase text-muted">{{ now()->translatedFormat('F Y') }}</div>
                <div class="fs-3 fw-bold text-success mt-1">Rp {{ number_format($monthlySales, 0, ',', '.') }}</div>
            </div>
            <div class="mt-3">
                <div class="text-muted small mb-1">Jumlah Kasir Aktif</div>
                <div class="fs-4 fw-bold">{{ $totalKasir }} <small class="fs-6 text-muted">orang</small></div>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-success btn-sm mt-3">
                <i class="bi bi-bar-chart me-1"></i>Lihat Laporan Lengkap
            </a>
        </div>
    </div>
</div>

{{-- Produk Terlaris --}}
<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
        <span class="fw-semibold small"><i class="bi bi-trophy me-1 text-warning"></i>Produk Terlaris</span>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:0.78rem;">Lihat Laporan</a>
    </div>
    @if($topProducts->isEmpty())
        <div class="text-center py-3 text-muted small">Belum ada data penjualan.</div>
    @else
    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>Produk</th><th class="text-center">Total Terjual</th><th class="text-end">Total Pendapatan</th></tr>
            </thead>
            <tbody>
            @foreach($topProducts as $i => $item)
                <tr>
                    <td>
                        <span style="font-family:'Georgia',serif;font-weight:800;font-size:0.88rem;color:#1a2035;">#{{ $i + 1 }}</span>
                    </td>
                    <td class="fw-semibold small">{{ $item->product->name }}</td>
                    <td class="text-center">
                        <span class="badge bg-success">{{ $item->total_sold }} {{ $item->product->unit }}</span>
                    </td>
                    <td class="text-end small">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Tabel Transaksi Terbaru + Stok Menipis --}}
<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                <span class="fw-semibold small">Transaksi Terbaru</span>
                <a href="{{ route('admin.reports.daily') }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:0.78rem;">Laporan Hari Ini</a>
            </div>
            @if($recentTransactions->isEmpty())
                <div class="text-center py-4 text-muted small">Belum ada transaksi.</div>
            @else
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead class="table-light"><tr><th>Invoice</th><th>Kasir</th><th>Total</th><th>Waktu</th></tr></thead>
                    <tbody>
                    @foreach($recentTransactions as $trx)
                        <tr>
                            <td><small class="text-muted">{{ $trx->invoice_number }}</small></td>
                            <td class="small">{{ $trx->user->name }}</td>
                            <td class="small fw-semibold">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td><small class="text-muted">{{ $trx->created_at->format('H:i') }}</small></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                <span class="fw-semibold small text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Stok Menipis</span>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size:0.78rem;">Kelola Stok</a>
            </div>
            @if($lowStockAlerts->isEmpty())
                <div class="text-center py-4 text-muted small">
                    <i class="bi bi-check-circle text-success d-block fs-3 mb-1"></i>Semua stok aman.
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 align-middle">
                    <thead class="table-light"><tr><th>Produk</th><th>Stok</th><th>Min</th></tr></thead>
                    <tbody>
                    @foreach($lowStockAlerts as $p)
                        <tr>
                            <td class="small fw-semibold">{{ $p->name }}</td>
                            <td><span class="badge bg-{{ $p->stock == 0 ? 'secondary' : 'danger' }}">{{ $p->stock }} {{ $p->unit }}</span></td>
                            <td><small class="text-muted">{{ $p->min_stock }}</small></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Penjualan',
            data: @json($chartData),
            backgroundColor: 'rgba(13, 110, 253, 0.15)',
            borderColor: '#0d6efd',
            borderWidth: 2,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => 'Rp ' + (v/1000).toLocaleString('id-ID') + 'k',
                    font: { size: 11 }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
</script>
@endpush
