@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')
<div class="card" style="max-width: 640px;">
    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Foto Produk --}}
            <div class="mb-4 text-center">
                <div class="mb-2">
                    <img id="previewImg" src="{{ asset('images/no-image.png') }}"
                        class="rounded border" style="width:140px;height:140px;object-fit:cover;">
                </div>
                <label class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-camera me-1"></i>Upload Foto
                    <input type="file" name="image" id="imageInput" accept="image/*" class="d-none" onchange="previewImage(this)">
                </label>
                @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div class="text-muted small mt-1">JPG, PNG, WEBP · Maks 2MB</div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
                        value="{{ old('category') }}" placeholder="cth: Sembako, Minuman">
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror"
                        value="{{ old('unit', 'pcs') }}" placeholder="pcs, kg, liter, dll" required>
                    @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Beli (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror"
                        value="{{ old('purchase_price', 0) }}" min="0" step="100" required>
                    @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="selling_price" class="form-control @error('selling_price') is-invalid @enderror"
                        value="{{ old('selling_price', 0) }}" min="0" step="100" required>
                    @error('selling_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok Awal <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                        value="{{ old('stock', 0) }}" min="0" required>
                    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" name="min_stock" class="form-control @error('min_stock') is-invalid @enderror"
                        value="{{ old('min_stock', 5) }}" min="0" required>
                    <small class="text-muted">Peringatan jika stok di bawah angka ini.</small>
                    @error('min_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('previewImg').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
