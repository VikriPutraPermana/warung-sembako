@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi Saya')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('kasir.transactions.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-cart-plus me-1"></i>Transaksi Baru
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Jumlah Item</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                    <th>Waktu</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td class="fw-semibold">{{ $trx->invoice_number }}</td>
                    <td>{{ $trx->items->count() }} item</td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->payment_amount, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->change_amount, 0, ',', '.') }}</td>
                    <td><small class="text-muted">{{ $trx->created_at->format('d/m/Y H:i') }}</small></td>
                    <td>
                        <a href="{{ route('kasir.transactions.show', $trx) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
