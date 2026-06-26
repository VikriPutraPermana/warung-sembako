@extends('layouts.app')
@section('title', 'Riwayat Restok')
@section('page-title', 'Riwayat Penambahan Stok')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="d-flex flex-wrap gap-2 align-items-end" method="GET">
            <div>
                <label class="form-label mb-1 small">Filter Produk</label>
                <select name="product_id" class="form-select form-select-sm" style="min-width:180px;max-width:260px;">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
            @if(request('product_id'))
                <a href="{{ route('admin.restock-logs.index') }}" class="btn btn-sm btn-outline-danger">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Ditambah Oleh</th>
                    <th class="text-center">Jumlah Ditambah</th>
                    <th class="text-center">Stok Sebelum</th>
                    <th class="text-center">Stok Sesudah</th>
                    <th>Catatan</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
            @forelse($logs as $i => $log)
                <tr>
                    <td>{{ $logs->firstItem() + $i }}</td>
                    <td class="fw-semibold small">{{ $log->product->name }}</td>
                    <td class="small">{{ $log->user->name }}</td>
                    <td class="text-center">
                        <span class="badge bg-success">+{{ $log->quantity }} {{ $log->product->unit }}</span>
                    </td>
                    <td class="text-center text-muted small">{{ $log->stock_before }}</td>
                    <td class="text-center fw-semibold">{{ $log->stock_after }}</td>
                    <td class="small text-muted">{{ $log->note ?? '-' }}</td>
                    <td><small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada riwayat restok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="card-footer">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
