@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
<div class="row g-3">
    <div class="col-md-5">
        {{-- Struk --}}
        <div class="card" id="struk">
            <div class="card-body p-3" style="font-family:'Courier New',monospace;font-size:0.82rem;">
                <div class="text-center mb-2">
                    <i class="bi bi-shop-window d-block mb-1" style="font-size:1.6rem;"></i>
                    <div class="fw-bold" style="font-size:1rem;letter-spacing:.5px;">{{ $storeSettings['name'] }}</div>
                    <div class="text-muted small">{{ $storeSettings['address'] }}</div>
                    @if($storeSettings['phone'])
                    <div class="small"><i class="bi bi-telephone-fill me-1"></i>{{ $storeSettings['phone'] }}</div>
                    @endif
                </div>
                <hr style="border-style:dashed;margin:6px 0;">
                <div class="d-flex justify-content-between small">
                    <span>No. Invoice</span><span class="fw-bold">{{ $transaction->invoice_number }}</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Tanggal</span><span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Kasir</span><span>{{ $transaction->user->name }}</span>
                </div>
                @if($transaction->isCancelled())
                <div class="text-center mt-1">
                    <span class="badge bg-danger">DIBATALKAN</span>
                </div>
                @endif
                <hr style="border-style:dashed;margin:6px 0;">
                @foreach($transaction->items as $item)
                <div class="mb-1">
                    <div class="small fw-semibold">{{ $item->product->name }}</div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        <span class="text-dark fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                @endforeach
                <hr style="border-style:dashed;margin:6px 0;">
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-bold">TOTAL</span>
                    <span class="fw-bold fs-6">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Bayar</span><span>Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Kembalian</span>
                    <span class="fw-bold text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                </div>
                <hr style="border-style:dashed;margin:8px 0;">
                <div class="text-center mb-2">
                    <div id="qrcode" style="display:inline-block;"></div>
                    <div class="text-muted" style="font-size:0.68rem;">{{ $transaction->invoice_number }}</div>
                </div>
                <div class="text-center small text-muted">
                    {{ $storeSettings['note'] }}
                </div>
            </div>
        </div>
        <div class="mt-2 no-print">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="col-md-7 no-print">
        <div class="card mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                <span class="fw-semibold small">Info Transaksi</span>
                @if($transaction->isCancelled())
                    <span class="badge bg-danger">Dibatalkan</span>
                @else
                    <span class="badge bg-success">Selesai</span>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                    @foreach($transaction->items as $item)
                        <tr>
                            <td class="small fw-semibold">{{ $item->product->name }}</td>
                            <td class="small">{{ $item->quantity }} {{ $item->product->unit }}</td>
                            <td class="small">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="small fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                <div class="row justify-content-end">
                    <div class="col-8">
                        <table class="table table-sm mb-0">
                            <tr><td class="text-muted">Total</td><td class="fw-bold text-end">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td></tr>
                            <tr><td class="text-muted">Bayar</td><td class="text-end">Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</td></tr>
                            <tr class="table-success"><td class="fw-bold">Kembalian</td><td class="fw-bold text-end text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Batalkan Transaksi --}}
        @if(!$transaction->isCancelled())
        <div class="card border-danger">
            <div class="card-header bg-white text-danger fw-semibold py-2 small">
                <i class="bi bi-x-circle me-1"></i>Batalkan Transaksi
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">
                    Membatalkan transaksi akan <strong>mengembalikan stok</strong> semua produk secara otomatis.
                    Tindakan ini tidak bisa diurungkan.
                </p>
                <form action="{{ route('admin.transactions.cancel', $transaction) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin membatalkan transaksi {{ $transaction->invoice_number }}? Stok akan dikembalikan.')">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Pembatalan (opsional)</label>
                        <input type="text" name="cancelled_reason" class="form-control form-control-sm"
                            placeholder="cth: Salah input, customer batal beli...">
                    </div>
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Batalkan Transaksi
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="alert alert-danger">
            <strong>Transaksi dibatalkan</strong><br>
            <small>Alasan: {{ $transaction->cancelled_reason ?? 'Tidak ada keterangan' }}</small>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qrcode'), {
    text: '{{ $transaction->invoice_number }}',
    width: 80, height: 80,
    colorDark: '#000000', colorLight: '#ffffff'
});
</script>
@endpush
