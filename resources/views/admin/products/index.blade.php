@extends('layouts.app')

@section('title', 'Kelola Produk')
@section('page-title', 'Kelola Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <form class="d-flex flex-wrap gap-2" method="GET">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama/kategori..."
            value="{{ request('search') }}" style="width:200px;min-width:140px;">
        <select name="category" class="form-select form-select-sm" style="width:160px;min-width:120px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-outline-secondary">Filter</button>
        @if(request('search') || request('category'))
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-danger">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Produk
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th width="40">#</th>
                    <th width="60">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $i => $product)
                <tr>
                    <td>{{ $products->firstItem() + $i }}</td>
                    <td>
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                            class="rounded" style="width:44px;height:44px;object-fit:cover;">
                    </td>
                    <td class="fw-semibold">{{ $product->name }}</td>
                    <td>{{ $product->category ?? '-' }}</td>
                    <td>{{ $product->unit }}</td>
                    <td>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td>
                        @if($product->stock == 0)
                            <span class="badge bg-secondary">Habis</span>
                        @elseif($product->isLowStock())
                            <span class="badge bg-danger">{{ $product->stock }}</span>
                        @else
                            <span class="badge bg-success">{{ $product->stock }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-success"
                                data-bs-toggle="modal"
                                data-bs-target="#restockModal"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-stock="{{ $product->stock }}"
                                data-unit="{{ $product->unit }}"
                                data-action="{{ route('admin.products.restock', $product) }}"
                                title="Tambah Stok">
                                <i class="bi bi-plus-square"></i>
                            </button>
                            <a href="{{ route('admin.products.edit', $product) }}"
                                class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4 text-muted">Belum ada produk.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="card-footer">{{ $products->links() }}</div>
    @endif
</div>

{{-- Modal Restock — SATU modal shared, diisi via JS --}}
<div class="modal fade" id="restockModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Tambah Stok</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="restockForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-2 fw-semibold" id="restockProductName"></p>
                    <label class="form-label small">Jumlah Tambah (<span id="restockUnit"></span>)</label>
                    <input type="number" name="quantity" id="restockQty" class="form-control mb-1" min="1" value="1" required>
                    <small class="text-muted d-block mb-3">Stok saat ini: <span id="restockCurrentStock"></span></small>
                    <label class="form-label small">Catatan (opsional)</label>
                    <input type="text" name="note" class="form-control form-control-sm"
                        placeholder="cth: Beli dari supplier A, tanggal masuk...">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success">Tambah Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('restockModal').addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    document.getElementById('restockProductName').textContent  = btn.dataset.name;
    document.getElementById('restockUnit').textContent         = btn.dataset.unit;
    document.getElementById('restockCurrentStock').textContent = btn.dataset.stock + ' ' + btn.dataset.unit;
    document.getElementById('restockForm').action              = btn.dataset.action;
    document.getElementById('restockQty').value                = 1;
});
</script>
@endpush
