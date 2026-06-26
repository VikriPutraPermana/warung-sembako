@extends('layouts.app')
@section('title', 'Blackbox Testing')
@section('page-title', 'Dokumentasi Blackbox Testing')

@push('styles')
<style>
@media print {
    .no-print { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .sidebar, .topbar { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    h5, h6 { page-break-after: avoid; }
    table { page-break-inside: avoid; font-size: 10px; }
    .badge { border: 1px solid #198754; color: #198754 !important; background: none !important; }
}
.table th { font-size: 0.78rem; }
.table td { font-size: 0.8rem; vertical-align: top; }
.module-title { background: #1a2035; color: #fff; padding: 6px 14px; border-radius: 6px 6px 0 0; font-size: 0.85rem; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <p class="text-muted mb-0 small">
            Sistem Informasi Manajemen Stok & Penjualan — Warung Sembako Ahmad
        </p>
    </div>
    <button onclick="window.print()" class="btn btn-primary btn-sm">
        <i class="bi bi-printer me-1"></i>Cetak / Export PDF
    </button>
</div>

{{-- Header Dokumen --}}
<div class="card mb-4 p-4 text-center" style="border-top: 4px solid #1a2035;">
    <h5 class="fw-bold mb-1">TABEL PENGUJIAN BLACKBOX TESTING</h5>
    <div class="text-muted small">Sistem Informasi Manajemen Stok dan Penjualan Berbasis Web</div>
    <div class="text-muted small">Studi Kasus: Warung Sembako Ahmad — Laravel 10</div>
    <div class="mt-2">
        <span class="badge bg-success">Total: {{ collect($testCases)->sum(fn($m) => count($m['cases'])) }} Test Case</span>
        <span class="badge bg-primary ms-1">{{ count($testCases) }} Modul</span>
    </div>
</div>

@php $globalNo = 1; @endphp
@foreach($testCases as $module)
<div class="mb-4">
    <div class="module-title">
        <i class="bi bi-grid-3x3-gap me-2"></i>{{ $module['module'] }}
    </div>
    <div class="card" style="border-radius: 0 0 10px 10px; border-top: none;">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th width="40" class="text-center">No</th>
                        <th width="220">Skenario Pengujian</th>
                        <th>Data Input / Kondisi</th>
                        <th>Output yang Diharapkan</th>
                        <th width="90" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($module['cases'] as $case)
                    <tr>
                        <td class="text-center fw-semibold">{{ $globalNo++ }}</td>
                        <td>{{ $case['skenario'] }}</td>
                        <td class="text-muted">{{ $case['input'] }}</td>
                        <td>{{ $case['expected'] }}</td>
                        <td class="text-center">
                            @if($case['status'] === 'Berhasil')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-lg me-1"></i>{{ $case['status'] }}
                                </span>
                            @else
                                <span class="badge bg-danger">{{ $case['status'] }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

{{-- Kesimpulan --}}
<div class="card p-4 mt-2" style="border-top: 3px solid #198754;">
    <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-check me-2 text-success"></i>Kesimpulan Pengujian</h6>
    @php
        $total = collect($testCases)->sum(fn($m) => count($m['cases']));
        $berhasil = collect($testCases)->sum(fn($m) => collect($m['cases'])->where('status', 'Berhasil')->count());
    @endphp
    <div class="row g-3 mb-3">
        <div class="col-md-3 text-center">
            <div class="fs-2 fw-bold text-primary">{{ $total }}</div>
            <div class="small text-muted">Total Test Case</div>
        </div>
        <div class="col-md-3 text-center">
            <div class="fs-2 fw-bold text-success">{{ $berhasil }}</div>
            <div class="small text-muted">Berhasil</div>
        </div>
        <div class="col-md-3 text-center">
            <div class="fs-2 fw-bold text-danger">{{ $total - $berhasil }}</div>
            <div class="small text-muted">Gagal</div>
        </div>
        <div class="col-md-3 text-center">
            <div class="fs-2 fw-bold text-success">{{ number_format(($berhasil / $total) * 100, 0) }}%</div>
            <div class="small text-muted">Tingkat Keberhasilan</div>
        </div>
    </div>
    <p class="text-muted small mb-0">
        Berdasarkan hasil pengujian blackbox testing yang telah dilakukan terhadap {{ $total }} test case
        pada {{ count($testCases) }} modul, seluruh fungsi utama sistem berjalan sesuai dengan output yang diharapkan
        dengan tingkat keberhasilan <strong>{{ number_format(($berhasil / $total) * 100, 0) }}%</strong>.
        Sistem Informasi Manajemen Stok dan Penjualan Warung Sembako Ahmad dinyatakan
        <strong class="text-success">layak digunakan</strong>.
    </p>
</div>
@endsection
