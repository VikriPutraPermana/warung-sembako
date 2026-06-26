@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="card" style="max-width: 640px;">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            {{-- Foto Produk --}}
            <div class="mb-4 text-center">
                <div class="mb-2">
                    <img id="previewImg" src="{{ $product->image_url }}"
                        class="rounded border" style="width:140px;height:140px;object-fit:cover;">
                </div>
                <div class="d-flex justify-content-center gap-2">
                    <label class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-camera me-1"></i>Ganti Foto
                        <input type="file" name="image" accept="image/*" class="d-none" onchange="previewImage(this)">
                    </label>
                    @if($product->image)
                    <div class="form-check d-flex align-items-center gap-1 ms-1">
                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImg">
                        <label class="form-check-label small text-danger" for="removeImg">Hapus foto</label>
                    </div>
                    @endif
                </div>
                @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <div class="text-muted small mt-1">JPG, PNG, WEBP · Maks 2MB</div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $product->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori</label>
                    <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
                        value="{{ old('category', $product->category) }}">
                    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                    <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror"
                        value="{{ old('unit', $product->unit) }}" required>
                    @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Beli (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="purchase_price" class="form-control @error('purchase_price') is-invalid @enderror"
                        value="{{ old('purchase_price', $product->purchase_price) }}" min="0" step="100" required>
                    @error('purchase_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="selling_price" class="form-control @error('selling_price') is-invalid @enderror"
                        value="{{ old('selling_price', $product->selling_price) }}" min="0" step="100" required>
                    @error('selling_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok Saat Ini</label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror"
                        value="{{ old('stock', $product->stock) }}" min="0" required>
                    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok Minimum</label>
                    <input type="number" name="min_stock" class="form-control @error('min_stock') is-invalid @enderror"
                        value="{{ old('min_stock', $product->min_stock) }}" min="0" required>
                    @error('min_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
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
