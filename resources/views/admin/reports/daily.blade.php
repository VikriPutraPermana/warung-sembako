@extends('layouts.app')

@section('title', 'Laporan Harian')
@section('page-title', 'Laporan Penjualan Harian')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="d-flex gap-2 align-items-end" method="GET">
            <div>
                <label class="form-label mb-1 small">Tanggal</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}">
            </div>
            <button class="btn btn-sm btn-primary">Tampilkan</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary">Laporan Bulanan</a>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card p-3 text-center">
            <small class="text-muted">Total Transaksi</small>
            <h3 class="fw-bold text-primary">{{ $totalTransactions }}</h3>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 text-center">
            <small class="text-muted">Total Pendapatan</small>
            <h3 class="fw-bold text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Kasir</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td><small class="fw-semibold">{{ $trx->invoice_number }}</small></td>
                    <td>{{ $trx->user->name }}</td>
                    <td>
                        @foreach($trx->items as $item)
                            <small class="d-block">{{ $item->product->name }} ({{ $item->quantity }}x)</small>
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->payment_amount, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->change_amount, 0, ',', '.') }}</td>
                    <td><small class="text-muted">{{ $trx->created_at->format('H:i') }}</small></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada transaksi pada tanggal ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
