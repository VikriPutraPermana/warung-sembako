@extends('layouts.app')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="card stat-card green p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted" style="font-size:0.75rem;">Penjualan Hari Ini</small>
                    <div class="fw-bold mt-1" style="font-size:clamp(0.9rem,3vw,1.3rem);">
                        Rp {{ number_format($myTodaySales, 0, ',', '.') }}
                    </div>
                </div>
                <i class="bi bi-cash-coin fs-2 text-success opacity-50 d-none d-sm-block"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="card stat-card blue p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted" style="font-size:0.75rem;">Transaksi Hari Ini</small>
                    <div class="fw-bold mt-1" style="font-size:clamp(1.2rem,4vw,1.5rem);">
                        {{ $myTodayTransactions }}
                    </div>
                </div>
                <i class="bi bi-receipt fs-2 text-primary opacity-50 d-none d-sm-block"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card stat-card orange p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted" style="font-size:0.75rem;">Produk Tersedia</small>
                    <div class="fw-bold mt-1" style="font-size:clamp(1.2rem,4vw,1.5rem);">
                        {{ $totalProducts }} <small class="fs-6 fw-normal text-muted">produk</small>
                    </div>
                </div>
                <i class="bi bi-box-seam fs-2 text-warning opacity-50 d-none d-sm-block"></i>
            </div>
        </div>
    </div>
</div>

<div class="d-grid d-sm-flex gap-2 mb-4">
    <a href="{{ route('kasir.transactions.create') }}" class="btn btn-success btn-lg">
        <i class="bi bi-cart-plus me-2"></i>Transaksi Baru
    </a>
    <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline-primary btn-lg">
        <i class="bi bi-receipt me-2"></i>Riwayat Transaksi
    </a>
</div>

<div class="card">
    <div class="card-body pb-0">
        <h6 class="fw-semibold mb-3">Transaksi Terakhir Saya</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
            @forelse($recentTransactions as $trx)
                <tr>
                    <td><a href="{{ route('kasir.transactions.show', $trx) }}" class="text-decoration-none fw-semibold">{{ $trx->invoice_number }}</a></td>
                    <td>{{ $trx->items->count() }} item</td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td><small class="text-muted">{{ $trx->created_at->format('d/m/Y H:i') }}</small></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada transaksi hari ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
