@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@push('styles')
<style>
@media print {
    body * { visibility: hidden; }
    #struk, #struk * { visibility: visible; }
    #struk {
        position: fixed; top: 0; left: 0;
        width: 76mm; padding: 4mm;
        font-family: 'Courier New', monospace;
        font-size: 11px; color: #000;
    }
}
</style>
@endpush

@section('content')
<div class="row g-3">
    {{-- Struk Cetak --}}
    <div class="col-md-5">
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
                    <span>Total Item</span>
                    <span>{{ $transaction->items->sum('quantity') }} pcs</span>
                </div>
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

        <div class="d-flex gap-2 mt-2 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer me-1"></i>Cetak Struk
            </button>
            <a href="{{ route('kasir.transactions.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-cart-plus me-1"></i>Transaksi Baru
            </a>
            <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    {{-- Rincian Transaksi --}}
    <div class="col-md-7 no-print">
        <div class="card">
            <div class="card-header bg-white fw-semibold py-2 small">Rincian Transaksi</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Produk</th><th>Qty</th><th>Harga Satuan</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                    @foreach($transaction->items as $item)
                        <tr>
                            <td class="fw-semibold small">{{ $item->product->name }}</td>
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
                    <div class="col-md-7">
                        <table class="table table-sm mb-0">
                            <tr>
                                <td class="text-muted">Total Item</td>
                                <td class="text-end">{{ $transaction->items->sum('quantity') }} pcs</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Total Belanja</td>
                                <td class="fw-bold text-end">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Jumlah Bayar</td>
                                <td class="text-end">Rp {{ number_format($transaction->payment_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-success">
                                <td class="fw-bold">Kembalian</td>
                                <td class="fw-bold text-end text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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
