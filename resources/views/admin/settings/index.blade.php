@extends('layouts.app')
@section('title', 'Profil Toko')
@section('page-title', 'Profil Toko')

@section('content')
<div class="card" style="max-width:560px;">
    <div class="card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Toko <span class="text-danger">*</span></label>
                <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror"
                    value="{{ old('store_name', $storeSettings['name']) }}" required>
                @error('store_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="store_address" rows="2"
                    class="form-control @error('store_address') is-invalid @enderror" required>{{ old('store_address', $storeSettings['address']) }}</textarea>
                @error('store_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">No. HP / Telepon</label>
                    <input type="text" name="store_phone" class="form-control"
                        value="{{ old('store_phone', $storeSettings['phone']) }}" placeholder="0812-xxxx-xxxx">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Pemilik</label>
                    <input type="text" name="store_owner" class="form-control"
                        value="{{ old('store_owner', $storeSettings['owner']) }}">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Catatan di Struk</label>
                <input type="text" name="store_note" class="form-control"
                    value="{{ old('store_note', $storeSettings['note']) }}"
                    placeholder="cth: Terima kasih telah berbelanja!">
                <small class="text-muted">Muncul di bagian bawah struk cetak.</small>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-1"></i>Simpan Pengaturan
            </button>
        </form>
    </div>
</div>

<div class="card mt-4" style="max-width:560px;">
    <div class="card-header bg-white fw-semibold py-2 small">Preview Struk</div>
    <div class="card-body p-3 text-center" style="font-family:'Courier New',monospace;font-size:0.82rem;">
        <div class="fw-bold">{{ $storeSettings['name'] }}</div>
        <div class="text-muted small">{{ $storeSettings['address'] }}</div>
        @if($storeSettings['phone'])<div class="text-muted small">Telp: {{ $storeSettings['phone'] }}</div>@endif
        <hr style="border-style:dashed;">
        <div class="text-muted small fst-italic">... item belanja ...</div>
        <hr style="border-style:dashed;">
        <div class="text-muted small">{{ $storeSettings['note'] }}</div>
    </div>
</div>
@endsection
