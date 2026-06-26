@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="d-flex flex-wrap gap-2 align-items-end" method="GET">
            <div>
                <label class="form-label mb-1 small">Bulan</label>
                <select name="month" class="form-select form-select-sm">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="form-label mb-1 small">Tahun</label>
                <select name="year" class="form-select form-select-sm">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button class="btn btn-sm btn-primary">Tampilkan</button>
            <a href="{{ route('admin.reports.export', ['month' => $month, 'year' => $year]) }}" class="btn btn-sm btn-outline-success">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
            <a href="{{ route('admin.reports.daily') }}" class="btn btn-sm btn-outline-secondary">Laporan Harian</a>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <small class="text-muted">Total Transaksi</small>
            <h3 class="fw-bold text-primary">{{ $totalTransactions }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <small class="text-muted">Total Pendapatan</small>
            <h3 class="fw-bold text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <small class="text-muted">Estimasi Keuntungan</small>
            <h3 class="fw-bold text-warning">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h3>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Status</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Waktu</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($transactions as $trx)
                <tr class="{{ $trx->isCancelled() ? 'table-danger' : '' }}">
                    <td>
                        <small class="fw-semibold {{ $trx->isCancelled() ? 'text-danger text-decoration-line-through' : '' }}">
                            {{ $trx->invoice_number }}
                        </small>
                    </td>
                    <td>
                        @if($trx->isCancelled())
                            <span class="badge bg-danger">Dibatalkan</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td class="small">{{ $trx->user->name }}</td>
                    <td class="small {{ $trx->isCancelled() ? 'text-muted text-decoration-line-through' : '' }}">
                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                    </td>
                    <td class="small">Rp {{ number_format($trx->payment_amount, 0, ',', '.') }}</td>
                    <td class="small">Rp {{ number_format($trx->change_amount, 0, ',', '.') }}</td>
                    <td><small class="text-muted">{{ $trx->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>
                        <a href="{{ route('admin.transactions.show', $trx) }}"
                            class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:0.78rem;">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada transaksi di periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
