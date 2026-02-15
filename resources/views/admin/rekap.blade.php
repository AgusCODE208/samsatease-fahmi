@extends('layouts.app')

@section('title', 'Rekap Keuangan')

<style>
    /* ==========================================
       GLOBAL FONT SIZING - KONSISTEN DENGAN MANAGEMENT
       ========================================== */
    * {
        font-size: 0.95rem !important;
    }

    /* HEADING - HIERARKI */
    h1, h2, h3, h4, h5, h6,
    .h1, .h2, .h3, .h4, .h5, .h6 {
        font-size: 1rem !important;
        margin-bottom: 0.25rem !important;
        font-weight: 600 !important;
    }

    h4.fw-semibold, .modal-title {
        font-size: 1.1rem !important;
    }

    /* BREADCRUMB */
    .breadcrumb-item, .breadcrumb-item a, .breadcrumb-item.active {
        font-size: 0.85rem !important;
    }

    /* CARD TITLE */
    .card-header h5, .card-header h6 {
        font-size: 0.95rem !important;
        font-weight: 600 !important;
    }

    /* BADGE - TIDAK PUDAR */
    .badge, .badge * {
        font-size: 0.8rem !important;
        font-weight: normal !important;
        padding: 0.25rem 0.5rem !important;
    }

    /* HAPUS OVERRIDE YANG MEMBUAT BADGE ABU-ABU */
    .badge.bg-success, .badge.bg-info, .badge.bg-warning {
        background-color: var(--success) !important;
        color: white !important;
        border: none !important;
    }
    .badge.bg-success { background-color: var(--success) !important; }
    .badge.bg-info { background-color: var(--info) !important; }
    .badge.bg-warning { background-color: var(--warning) !important; }

    /* BUTTON */
    .btn {
        font-size: 0.85rem !important;
    }
    .btn-sm, .btn-group-sm > .btn {
        font-size: 0.8rem !important;
        padding: 0.25rem 0.5rem !important;
    }
    .btn-xs {
        font-size: 0.75rem !important;
        padding: 0.15rem 0.4rem !important;
    }

    /* TABLE */
    .table, .table * {
        font-size: 0.85rem !important;
    }
    .table td, .table th {
        padding: 0.5rem 0.25rem !important;
    }
    .table th {
        font-weight: 600 !important;
    }
    code, pre {
        font-size: 0.8rem !important;
    }

    /* FORM */
    .form-control, .form-select {
        font-size: 0.9rem !important;
        padding: 0.3rem 0.5rem !important;
    }
    .form-control-sm, .form-select-sm {
        font-size: 0.8rem !important;
        padding: 0.25rem 0.4rem !important;
    }
    .form-label {
        font-size: 0.85rem !important;
        margin-bottom: 0.15rem !important;
        font-weight: 500;
    }

    /* INPUT GROUP */
    .input-group-text {
        font-size: 0.8rem !important;
        padding: 0.3rem 0.5rem !important;
    }

    /* TEXT UTILITY */
    .text-secondary, .text-muted {
        font-size: 0.85rem !important;
    }
    small, .small {
        font-size: 0.8rem !important;
    }
    .fs-6 { font-size: 1rem !important; }
    .fs-7 { font-size: 0.85rem !important; }
    .fs-8 { font-size: 0.8rem !important; }

    /* CARD STYLING - MINIMALIS SEPERTI MANAGEMENT */
    .card {
        border: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        margin-bottom: 0.75rem;
    }
    .card-body {
        padding: 0.75rem !important;
    }
    .card-header {
        padding: 0.6rem 0.75rem 0 !important;
        background: white !important;
        border-bottom: 1px solid #e5e7eb !important;
    }

    /* HILANGKAN EFEK HOVER TRANSFORM */
    .card:hover {
        transform: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05) !important;
    }

    /* SUMMARY ITEMS - SAMA PERSIS MANAGEMENT */
    .summary-item {
        padding: 0.5rem !important;
        background: #f9fafb !important;
        border-radius: 0.25rem;
        text-align: center;
    }
    .summary-item i {
        font-size: 1rem !important;
        margin-bottom: 0.1rem;
    }
    .summary-item .fw-bold {
        font-size: 0.95rem !important;
    }
    .summary-item small {
        font-size: 0.75rem !important;
    }

    /* PAGINATION */
    .pagination {
        margin-bottom: 0;
        gap: 0.1rem;
    }
    .page-link {
        padding: 0.2rem 0.5rem;
        font-size: 0.8rem !important;
        border: 1px solid #e5e7eb;
        color: #1f2937;
    }
    .page-item.active .page-link {
        background-color: #0a5c8c;
        border-color: #0a5c8c;
        color: white;
    }

    /* BREADCRUMB */
    .breadcrumb {
        font-size: 0.85rem !important;
    }

    /* MODAL STYLING - KONSISTEN */
    .modal-title {
        font-size: 1rem !important;
        font-weight: 600;
    }
    .modal-header, .modal-footer {
        padding: 0.6rem 0.75rem !important;
    }
    .modal-body {
        padding: 0.75rem !important;
    }
    .modal-header {
        border-bottom: none !important;
    }
    .modal-footer {
        border-top: none !important;
    }
    .modal-content {
        border: none !important;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    }

    /* ALERT */
    .alert {
        padding: 0.5rem 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.9rem !important;
        border: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    /* ==========================================
       WARNA - SAMA PERSIS MANAGEMENT
       ========================================== */
    :root {
        --primary-color: #0a5c8c;
        --secondary-color: #4b5563;
        --success: #0e7c4a;
        --danger: #a12b2b;
        --warning: #9a5c0e;
        --info: #0a6a74;
        --light: #f9fafb;
        --dark: #111827;
    }

    .text-primary { color: var(--primary-color) !important; }
    .text-success { color: var(--success) !important; }
    .text-danger { color: var(--danger) !important; }
    .text-warning { color: var(--warning) !important; }
    .text-info { color: var(--info) !important; }
    .text-secondary { color: var(--secondary-color) !important; }
    .text-purple { color: #7c3aed !important; }
    .text-teal { color: #14b8a6 !important; }

    .bg-primary { background-color: var(--primary-color) !important; }
    .bg-success { background-color: var(--success) !important; }
    .bg-danger { background-color: var(--danger) !important; }
    .bg-warning { background-color: var(--warning) !important; }
    .bg-info { background-color: var(--info) !important; }
    .bg-light { background-color: var(--light) !important; }
    .bg-purple { background-color: #7c3aed !important; }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    .btn-success {
        background-color: var(--success);
        border-color: var(--success);
    }
    .btn-danger {
        background-color: var(--danger);
        border-color: var(--danger);
    }
    .btn-warning {
        background-color: var(--warning);
        border-color: var(--warning);
        color: white;
    }
    .btn-info {
        background-color: var(--info);
        border-color: var(--info);
        color: white;
    }
    .btn-purple {
        background-color: #7c3aed !important;
        border-color: #7c3aed !important;
        color: white !important;
    }

    /* ==========================================
       BACKGROUND OPACITY - FIX TIDAK PUDAR
       ========================================== */
    .bg-primary.bg-opacity-10 {
        background-color: rgba(10, 92, 140, 0.1) !important;
    }
    .bg-success.bg-opacity-10 {
        background-color: rgba(14, 124, 74, 0.1) !important;
    }
    .bg-warning.bg-opacity-10 {
        background-color: rgba(154, 92, 14, 0.1) !important;
    }
    .bg-info.bg-opacity-10 {
        background-color: rgba(10, 106, 116, 0.1) !important;
    }
    .bg-danger.bg-opacity-10 {
        background-color: rgba(161, 43, 43, 0.1) !important;
    }
    .bg-secondary.bg-opacity-10 {
        background-color: rgba(75, 85, 99, 0.1) !important;
    }

    /* ==========================================
       CHECKBOX
       ========================================== */
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(10, 92, 140, 0.25);
    }

    /* ==========================================
       INPUT RUPIAH
       ========================================== */
    .input-rupiah {
        text-align: right;
        font-weight: 500;
        font-family: monospace;
        font-size: 0.85rem !important;
    }

    /* ==========================================
       STCK ITEM STYLING
       ========================================== */
    .stck-item {
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 0.25rem;
        border: 1px solid #e5e7eb;
        margin-bottom: 0.5rem;
    }

    .remove-stck-btn {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* ==========================================
       STICKY HEADER & FOOTER - FIX!
       ========================================== */
    .sticky-header thead th {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        border-bottom: 2px solid #dee2e6;
        box-shadow: 0 2px 2px -1px rgba(0,0,0,0.1);
    }

    .sticky-footer {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 10;
        border-top: 2px solid #dee2e6;
        box-shadow: 0 -2px 2px -1px rgba(0,0,0,0.1);
    }

    /* Tabel container scroll - fix shadow cutoff */
    .table-responsive {
        overflow: auto;
        max-height: 450px;
        border-radius: 0.25rem;
    }

    /* ==========================================
       RESPONSIVE - SAMA MANAGEMENT
       ========================================== */
    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }

        * { font-size: 0.9rem !important; }

        h1, h2, h3, h4, h5, h6 { font-size: 0.95rem !important; }

        .btn-sm {
            font-size: 0.75rem !important;
            padding: 0.2rem 0.4rem !important;
        }

        .table thead { display: none; }
        .table tbody tr {
            display: block;
            margin-bottom: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 0.25rem;
            padding: 0.5rem;
        }
        .table tbody td {
            display: block;
            text-align: right;
            padding: 0.35rem !important;
            border-bottom: 1px solid #f3f4f6;
            position: relative;
            padding-left: 45% !important;
        }
        .table tbody td:last-child { border-bottom: none; }
        .table tbody td:before {
            content: attr(data-label);
            position: absolute;
            left: 0.5rem;
            width: 40%;
            text-align: left;
            font-weight: 600;
            font-size: 0.75rem !important;
            color: var(--primary-color);
        }

        .modal-dialog { margin: 0.5rem !important; }
    }

    @media (max-width: 576px) {
        .modal-dialog {
            margin: 0 !important;
            max-width: 100% !important;
            min-height: 100vh;
        }
        .modal-content {
            border-radius: 0;
            min-height: 100vh;
        }
        .modal-body {
            max-height: calc(100vh - 120px) !important;
            overflow-y: auto;
        }
    }

    /* ==========================================
       FIX MODAL Z-INDEX
       ========================================== */
    .modal { z-index: 1060 !important; }
    .modal-backdrop { z-index: 1050 !important; }

    /* ==========================================
       STNK INFO BADGE
       ========================================== */
    .stnk-info-badge {
        font-size: 0.7rem !important;
        padding: 0.15rem 0.3rem !important;
        background-color: #e6f7e6 !important;
        color: #0e7c4a !important;
        border-radius: 3px;
        display: inline-block;
    }

    /* ==========================================
       REKAP STATUS BADGE
       ========================================== */
    .rekap-status-badge {
        font-size: 0.7rem !important;
        padding: 0.15rem 0.3rem !important;
        border-radius: 3px;
        display: inline-block;
        white-space: nowrap;
    }
</style>

@section('content')
<div class="container-fluid px-2 px-md-3">

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success border-0 mb-2" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger border-0 mb-2" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif
    @if(session('warning'))
    <div class="alert alert-warning border-0 mb-2" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <span>{{ session('warning') }}</span>
        </div>
    </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h4 class="mb-0 fw-semibold" style="font-size: 1rem;">
                <i class="bi bi-calculator me-2 text-primary"></i>Rekap Keuangan
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Rekap</li>
                </ol>
            </nav>
        </div>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                <i class="bi bi-info-circle me-1"></i>
                Total Faktur: {{ $fakturs->total() }}
            </span>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card border-0 mb-3">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('admin.rekap.index') }}" id="filterForm">
                <div class="row g-1 align-items-end">
                    {{-- SEARCH --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">
                            <i class="bi bi-search me-1"></i>Cari
                        </label>
                        <input type="text"
                               name="search"
                               id="searchInput"
                               class="form-control form-control-sm"
                               placeholder="No Polisi / Pemilik..."
                               value="{{ request('search') }}">
                    </div>

                    {{-- FILTER TANGGAL --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">
                            <i class="bi bi-calendar me-1"></i>Tanggal
                        </label>
                        <input type="date"
                               name="tanggal"
                               id="tanggalFilter"
                               class="form-control form-control-sm"
                               value="{{ request('tanggal') }}">
                    </div>

                    {{-- FILTER STATUS REKAP --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">
                            <i class="bi bi-flag me-1"></i>Status Rekap
                        </label>
                        <select name="status_rekap" id="statusRekapFilter" class="form-select form-select-sm filter-select">
                            <option value="belum" {{ request('status_rekap', 'belum') == 'belum' ? 'selected' : '' }}>
                                <i class="bi bi-hourglass me-1"></i>Belum Direkap
                            </option>
                            <option value="sudah" {{ request('status_rekap') == 'sudah' ? 'selected' : '' }}>
                                <i class="bi bi-check-circle me-1"></i>Sudah Direkap
                            </option>
                            <option value="semua" {{ request('status_rekap') == 'semua' ? 'selected' : '' }}>
                                <i class="bi bi-list me-1"></i>Semua Status
                            </option>
                        </select>
                    </div>

                    {{-- FILTER KATEGORI --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">
                            <i class="bi bi-tag me-1"></i>Kategori
                        </label>
                        <select name="kategori_id" id="kategoriFilter" class="form-select form-select-sm filter-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER WILAYAH --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">
                            <i class="bi bi-geo-alt me-1"></i>Wilayah
                        </label>
                        <select name="wilayah_id" id="wilayahFilter" class="form-select form-select-sm filter-select">
                            <option value="">Semua Wilayah</option>
                            @foreach($wilayahs as $wilayah)
                            <option value="{{ $wilayah->id }}" {{ request('wilayah_id') == $wilayah->id ? 'selected' : '' }}>
                                {{ $wilayah->nama_wilayah }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER WILAYAH BERANAK --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">
                            <i class="bi bi-diagram-3 me-1"></i>Wilayah²
                        </label>
                        <select name="wilayah_beranak_id" id="wilayahBeranakFilter" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @if(request('wilayah_id') && isset($wilayahBeranaksForFilter))
                                @foreach($wilayahBeranaksForFilter as $wb)
                                <option value="{{ $wb->id }}" {{ request('wilayah_beranak_id') == $wb->id ? 'selected' : '' }}>
                                    {{ $wb->nama_wilayah_beranak }}
                                </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- TOMBOL ACTION --}}
                    <div class="col-12 col-md-12 mt-2">
                        <div class="d-flex gap-1 justify-content-end">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-funnel me-1"></i>Terapkan Filter
                            </button>
                            @if(request()->hasAny(['search', 'tanggal', 'status_rekap', 'kategori_id', 'wilayah_id', 'wilayah_beranak_id']))
                            <a href="{{ route('admin.rekap.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Reset
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- FILTER AKTIF --}}
                @if(request()->hasAny(['search', 'tanggal', 'status_rekap', 'kategori_id', 'wilayah_id', 'wilayah_beranak_id']))
                <div class="mt-2 pt-2 border-top">
                    <small class="text-secondary">
                        <i class="bi bi-funnel-fill me-1 text-primary"></i>Filter aktif:
                        @if(request('search'))
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-search me-1"></i>{{ request('search') }}
                            </span>
                        @endif
                        @if(request('tanggal'))
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-calendar me-1"></i>{{ date('d/m/Y', strtotime(request('tanggal'))) }}
                            </span>
                        @endif
                        @if(request('status_rekap'))
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-flag me-1"></i>
                                @if(request('status_rekap') == 'belum') Belum Direkap
                                @elseif(request('status_rekap') == 'sudah') Sudah Direkap
                                @elseif(request('status_rekap') == 'semua') Semua Status
                                @endif
                            </span>
                        @endif
                        @if(request('kategori_id'))
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-tag me-1"></i>{{ $kategoris->find(request('kategori_id'))->nama_kategori ?? '' }}
                            </span>
                        @endif
                        @if(request('wilayah_id'))
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ $wilayahs->find(request('wilayah_id'))->nama_wilayah ?? '' }}
                            </span>
                        @endif
                        @if(request('wilayah_beranak_id'))
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-diagram-3 me-1"></i>{{ App\Models\WilayahBeranak::find(request('wilayah_beranak_id'))->nama_wilayah_beranak ?? '' }}
                            </span>
                        @endif
                    </small>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- FORM REKAP --}}
    <form method="POST" action="{{ route('admin.rekap.store') }}" id="rekapForm">
        @csrf
        <input type="hidden" name="kategori_id" id="kategoriIdHidden" value="{{ request('kategori_id') }}">
        <input type="hidden" name="transfer" id="transferNumeric">
        <input type="hidden" name="sisa_lama" id="sisaLamaNumeric">
        <input type="hidden" name="mutasi" id="mutasiNumeric">

        {{-- SIMPAN FILTER UNTUK REDIRECT --}}
        @if(request('search'))
        <input type="hidden" name="filter_search" value="{{ request('search') }}">
        @endif
        @if(request('tanggal'))
        <input type="hidden" name="filter_tanggal" value="{{ request('tanggal') }}">
        @endif
        @if(request('status_rekap'))
        <input type="hidden" name="filter_status_rekap" value="{{ request('status_rekap') }}">
        @endif
        @if(request('wilayah_id'))
        <input type="hidden" name="filter_wilayah_id" value="{{ request('wilayah_id') }}">
        @endif
        @if(request('wilayah_beranak_id'))
        <input type="hidden" name="filter_wilayah_beranak_id" value="{{ request('wilayah_beranak_id') }}">
        @endif

        <div class="row g-3">
            {{-- KOLOM KIRI: DAFTAR FAKTUR DENGAN STNK --}}
            <div class="col-12 col-lg-8">
                <div class="card border-0 h-100">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-card-checklist me-2 text-primary"></i>Daftar Faktur dengan STNK
                            </h5>
                            <div class="d-flex align-items-center gap-3">
                                <span class="text-secondary small">
                                    <i class="bi bi-check2-square me-1"></i>
                                    <span id="selectedCountText">0</span> terpilih
                                </span>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllFaktur">
                                    <label class="form-check-label" style="font-size: 0.85rem;">
                                        Pilih Semua
                                    </label>
                                </div>
                            </div>
                        </div>

                        @if(!request('kategori_id'))
                        <div class="alert alert-warning border-0 py-1 mt-2 mb-0" style="font-size: 0.75rem;">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Pilih kategori untuk mengambil sisa uang lama dan menambah STCK
                        </div>
                        @endif

                        {{-- INFO STATUS --}}
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-info">
                                <i class="bi bi-info-circle me-1"></i>
                                Menampilkan {{ $fakturs->firstItem() ?? 0 }}-{{ $fakturs->lastItem() ?? 0 }} dari {{ $fakturs->total() }} faktur
                            </small>
                            <div>
                                @if(request('status_rekap') == 'sudah')
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                                    <i class="bi bi-check-circle me-1"></i>Mode: Lihat Rekap
                                </span>
                                @elseif(request('status_rekap') == 'belum')
                                <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">
                                    <i class="bi bi-hourglass me-1"></i>Mode: Rekap Baru
                                </span>
                                @else
                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1">
                                    <i class="bi bi-list me-1"></i>Mode: Semua
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-2">
                        @if($fakturs->isEmpty())
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
                            </div>
                            <p class="mb-1 fw-semibold">Tidak ada faktur</p>
                            <small class="text-secondary d-block mb-3">
                                @if(request('status_rekap') == 'sudah')
                                    Belum ada faktur yang sudah direkap
                                @elseif(request('status_rekap') == 'belum')
                                    Semua faktur sudah direkap
                                @else
                                    Tidak ada faktur dengan STNK
                                @endif
                            </small>
                            <a href="{{ route('admin.management.index') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-arrow-left me-1"></i> Ke Management
                            </a>
                        </div>
                        @else
                        <div class="table-responsive" style="max-height: 450px; overflow-y: auto; border: 1px solid #e5e7eb; border-radius: 0.25rem;">
                            <table class="table table-sm table-hover mb-0 sticky-header">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;" class="text-center">
                                            <i class="bi bi-check-lg"></i>
                                        </th>
                                        <th>No Polisi</th>
                                        <th>Pemilik</th>
                                        <th>Dealer</th>
                                        <th>Wilayah</th>
                                        <th style="width: 100px;">Status</th>
                                        <th class="text-end" style="width: 100px;">Pajak STNK</th>
                                        <th class="text-end" style="width: 80px;">Adm</th>
                                        <th class="text-end" style="width: 100px;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $totalPajakAll = 0;
                                        $totalAdmAll = 0;
                                        $totalAll = 0;
                                    @endphp
                                    @foreach($fakturs as $faktur)
                                    @php
                                        $adm2 = $faktur->adm2 ?? 0;

                                        $pajak = $faktur->stnk->pajak ?? $faktur->pajak ?? 0;

                                        $totalWithAdm = $pajak + $adm2;

                                        $isRekap = !is_null($faktur->rekap_keuangan_id);

                                        $canRekapUlang = $isRekap && request('status_rekap') == 'sudah';
                                    @endphp
                                    <tr class="{{ $canRekapUlang ? 'table-info' : ($isRekap ? 'table-success' : '') }}">
                                        <td class="text-center">
                                            <div class="form-check">
                                                <input class="form-check-input faktur-checkbox"
                                                       type="checkbox"
                                                       name="faktur_ids[]"
                                                       value="{{ $faktur->id }}"
                                                       data-total="{{ $totalWithAdm }}"
                                                       data-adm2="{{ $adm2 }}"
                                                       data-pajak="{{ $pajak }}"
                                                       data-rekap-id="{{ $faktur->rekap_keuangan_id }}"
                                                       data-label="{{ $faktur->stnk->no_polisi ?? 'No Polisi' }}"
                                                       {{ $canRekapUlang ? 'checked' : '' }}>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-size: 0.85rem;">
                                                <strong>{{ $faktur->stnk->no_polisi ?? '-' }}</strong>
                                                @if($faktur->stnk && $faktur->stnk->progresif_ke > 1)
                                                <span class="stnk-info-badge ms-1">Prog.{{ $faktur->stnk->progresif_ke }}</span>
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            <small class="d-block">
                                                {{ $faktur->nama_pemilik ?? '-' }}
                                                @if($faktur->no_mesin)
                                                <span class="text-secondary d-block" style="font-size: 0.7rem;">
                                                    <i class="bi bi-gear me-1"></i>{{ $faktur->no_mesin }}
                                                </span>
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            @if($faktur->dealer)
                                            <small class="text-secondary d-block">
                                                {{ $faktur->dealer->nama_singkat ?? $faktur->dealer->nama_dealer ?? '-' }}
                                            </small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($faktur->wilayah)
                                            <div>
                                                <span style="font-size: 0.85rem;">
                                                    {{ $faktur->wilayah->nama_wilayah ?? '-' }}
                                                </span>
                                                @if($faktur->wilayahBeranak)
                                                <small class="d-block text-secondary" style="font-size: 0.7rem;">
                                                    <i class="bi bi-diagram-2 me-1"></i>{{ $faktur->wilayahBeranak->nama_wilayah_beranak }}
                                                </small>
                                                @endif
                                            </div>
                                            @endif
                                        </td>
                                        <td>
                                            {{-- BADGE STATUS REKAP --}}
                                            @if($isRekap)
                                            <span class="badge bg-success rekap-status-badge">
                                                <i class="bi bi-check-circle me-1"></i>Sudah Rekap
                                            </span>
                                            @if($faktur->rekapKeuangan)
                                            <small class="d-block text-secondary" style="font-size: 0.7rem;">
                                                <i class="bi bi-calendar me-1"></i>{{ date('d/m/Y', strtotime($faktur->rekapKeuangan->tanggal)) }}
                                            </small>
                                            @endif
                                            @else
                                            <span class="badge bg-warning rekap-status-badge">
                                                <i class="bi bi-hourglass me-1"></i>Belum Rekap
                                            </span>
                                            @endif

                                            {{-- TANDA UNTUK REKAP ULANG --}}
                                            @if($canRekapUlang)
                                            <small class="d-block text-info" style="font-size: 0.7rem;">
                                                <i class="bi bi-arrow-repeat me-1"></i>Akan direkap ulang
                                            </small>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-semibold">
                                                Rp {{ number_format($pajak, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <span class="text-success">
                                                Rp {{ number_format($adm2, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-semibold">
                                                Rp {{ number_format($totalWithAdm, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                    @php
                                        $totalPajakAll += $pajak;
                                        $totalAdmAll += $adm2;
                                        $totalAll += $totalWithAdm;
                                    @endphp
                                    @endforeach
                                </tbody>
                                <tfoot class="sticky-footer">
                                    <tr class="bg-light">
                                        <td colspan="6" class="text-end fw-semibold">
                                            <i class="bi bi-calculator me-1"></i>TOTAL SEMUA FAKTUR:
                                        </td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($totalPajakAll, 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold text-success">Rp {{ number_format($totalAdmAll, 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($totalAll, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        {{-- PAGINATION --}}
                        @if($fakturs instanceof \Illuminate\Pagination\LengthAwarePaginator && $fakturs->hasPages())
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-2 pt-2 border-top">
                            <small class="text-secondary mb-2 mb-md-0">
                                <i class="bi bi-list-ul me-1"></i>
                                Menampilkan {{ $fakturs->firstItem() }}-{{ $fakturs->lastItem() }} dari {{ $fakturs->total() }} faktur
                            </small>
                            <div class="pagination-wrapper">
                                {{ $fakturs->withQueryString()->links() }}
                            </div>
                        </div>
                        @else
                        <div class="mt-2 pt-2 border-top">
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary">
                                    <i class="bi bi-list-ul me-1"></i>Total Faktur: {{ $fakturs->count() }}
                                </small>
                                <small class="text-secondary">
                                    <i class="bi bi-check2-square me-1"></i>Terpilih: <span id="selectedCountText">0</span> faktur
                                </small>
                            </div>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM INPUT & PERHITUNGAN --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 h-100">
                    <div class="card-header">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-calculator me-2 text-primary"></i>Perhitungan Rekap
                        </h5>
                    </div>
                    <div class="card-body p-2">
                        {{-- INPUT TANGGAL REKAP --}}
                        <div class="mb-2">
                            <label class="form-label">
                                <i class="bi bi-calendar me-1"></i>Tanggal Rekap <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   name="tanggal"
                                   id="tanggalInput"
                                   class="form-control form-control-sm"
                                   value="{{ date('Y-m-d') }}"
                                   required>
                        </div>

                        {{-- TAMPILAN KATEGORI --}}
                        @if(request('kategori_id'))
                        <div class="mb-2">
                            <div class="p-2 bg-light rounded border-start border-2 border-primary">
                                <small class="text-secondary d-block">
                                    <i class="bi bi-tag me-1"></i>Kategori
                                </small>
                                <span class="fw-semibold">{{ $kategoris->find(request('kategori_id'))->nama_kategori ?? '-' }}</span>
                            </div>
                        </div>
                        @endif

                        {{-- INFO REKAP --}}
                        @if(request('status_rekap') == 'sudah')
                        <div class="alert alert-info border-0 py-1 mb-2" style="font-size: 0.75rem;">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            Mode: <strong>Rekap Ulang</strong> - Anda dapat mengupdate rekap yang sudah ada
                        </div>
                        @endif

                        {{-- SUMMARY FAKTUR TERPILIH --}}
                        <div class="mb-2 p-2 bg-light rounded">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">
                                    <i class="bi bi-check2-square me-1"></i>Faktur Terpilih
                                </small>
                                <span class="fw-semibold badge bg-primary" id="selectedCount">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total Pajak STNK</small>
                                <span id="totalPajakDisplay" class="fw-semibold">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total Adm (Proses)</small>
                                <span class="text-success fw-semibold" id="totalAdm2Display">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between pt-1 border-top">
                                <small class="fw-semibold">Total Faktur</small>
                                <span class="fw-semibold text-primary" id="totalFakturDisplay">Rp 0</span>
                            </div>
                        </div>

                        {{-- INPUT MUTASI --}}
                        <div class="mb-2">
                            <label class="form-label">
                                <i class="bi bi-arrow-left-right me-1"></i>Mutasi
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text"
                                       id="mutasiInput"
                                       class="form-control input-rupiah"
                                       value="0"
                                       placeholder="0">
                                <button type="button" class="btn btn-outline-secondary" id="toggleMutasiType" title="Toggle + / -">
                                    <i class="bi bi-plus" id="mutasiIcon"></i>
                                </button>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-secondary" id="mutasiInfo">(+) Tambah</small>
                                <small class="text-muted" id="mutasiPreview">Rp 0</small>
                            </div>
                        </div>

                        {{-- INPUT TRANSFER --}}
                        <div class="mb-2">
                            <label class="form-label">
                                <i class="bi bi-bank me-1"></i>Transfer <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text"
                                       id="transferInput"
                                       class="form-control input-rupiah"
                                       required
                                       value="0"
                                       placeholder="0">
                            </div>
                        </div>

                        {{-- INPUT SISA LAMA --}}
                        <div class="mb-2">
                            <label class="form-label">
                                <i class="bi bi-database me-1"></i>Sisa Uang Lama <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text"
                                       id="sisaLamaInput"
                                       class="form-control input-rupiah"
                                       required
                                       value="{{ number_format($sisaUangDefault, 0, ',', '.') }}"
                                       placeholder="0"
                                       {{ !request('kategori_id') ? 'readonly' : '' }}>
                            </div>
                            @if($sisaUangDefault > 0)
                            <small class="text-success d-block">
                                <i class="bi bi-database-check me-1"></i> Sisa sebelumnya: Rp {{ number_format($sisaUangDefault, 0, ',', '.') }}
                            </small>
                            @endif
                            @if(!request('kategori_id'))
                            <small class="text-warning d-block">
                                <i class="bi bi-exclamation-triangle me-1"></i> Pilih kategori untuk isi sisa lama
                            </small>
                            @endif
                        </div>

                        {{-- STCK SECTION --}}
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0">
                                    <i class="bi bi-file-text me-1"></i>Biaya STCK
                                </label>
                                @if(request('kategori_id') && !$biayaStcks->isEmpty())
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" id="addStckBtn">
                                    <i class="bi bi-plus me-1"></i>Tambah
                                </button>
                                @endif
                            </div>

                            @if(!request('kategori_id'))
                            <div class="alert alert-warning border-0 py-1 mb-0" style="font-size: 0.75rem;">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                Pilih kategori terlebih dahulu
                            </div>
                            @elseif($biayaStcks->isEmpty())
                            <div class="alert alert-info border-0 py-1 mb-0" style="font-size: 0.75rem;">
                                <i class="bi bi-info-circle me-1"></i>
                                Tidak ada biaya STCK untuk kategori ini
                            </div>
                            @else
                            <div id="stckItemsContainer"></div>

                            <div class="mt-2 pt-2 border-top">
                                <div class="d-flex justify-content-between">
                                    <small class="text-secondary">
                                        <i class="bi bi-calculator me-1"></i>Total STCK
                                    </small>
                                    <span class="fw-semibold text-warning" id="totalStckDisplay">Rp 0</span>
                                </div>
                            </div>
                            @endif
                        </div>

                        {{-- HASIL PERHITUNGAN DETAIL --}}
                        <div class="bg-light p-2 rounded mt-2">
                            <h6 class="mb-2 fw-semibold">
                                <i class="bi bi-pie-chart me-1"></i>Detail Perhitungan
                            </h6>

                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total Pajak STNK</small>
                                <span id="totalPajakResult">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total Adm (Proses)</small>
                                <span class="text-success" id="totalAdm2Result">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total STCK</small>
                                <span id="totalStckResult">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Mutasi</small>
                                <span id="mutasiResult">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between pt-1 border-top mb-1">
                                <small class="fw-semibold">Total Keseluruhan</small>
                                <span class="fw-semibold" id="totalKeseluruhanResult">Rp 0</span>
                            </div>

                            <hr class="my-1">

                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Transfer</small>
                                <span id="transferResult">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Sisa Lama</small>
                                <span id="sisaLamaResult">Rp 0</span>
                            </div>

                            <hr class="my-1">

                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total Wajib</small>
                                <span class="fw-semibold" id="totalWajibResult">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-secondary">Total Masuk</small>
                                <span class="fw-semibold text-info" id="totalMasukResult">Rp 0</span>
                            </div>

                            <div id="sisaUangContainer" class="d-none">
                                <div class="d-flex justify-content-between mt-1 pt-1 border-top">
                                    <small class="text-success">
                                        <i class="bi bi-plus-circle me-1"></i>Sisa Uang
                                    </small>
                                    <span class="fw-bold text-success" id="sisaUangResult">Rp 0</span>
                                </div>
                            </div>
                            <div id="sisaKurangContainer" class="d-none">
                                <div class="d-flex justify-content-between mt-1 pt-1 border-top">
                                    <small class="text-danger">
                                        <i class="bi bi-dash-circle me-1"></i>Kurang
                                    </small>
                                    <span class="fw-bold text-danger" id="sisaKurangResult">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        {{-- TOMBOL SIMPAN --}}
                        <button type="submit"
                                class="btn btn-sm btn-primary w-100 mt-3"
                                id="submitButton"
                                {{ !request('kategori_id') ? 'disabled' : '' }}>
                            <i class="bi bi-save me-1"></i>
                            {{ request('status_rekap') == 'sudah' ? 'Update Rekap' : 'Simpan Rekap' }}
                        </button>

                        @if(!request('kategori_id'))
                        <small class="text-danger d-block text-center mt-1">
                            <i class="bi bi-exclamation-triangle me-1"></i>Pilih kategori terlebih dahulu
                        </small>
                        @endif

                        {{-- INFO REKAP ULANG --}}
                        @if(request('status_rekap') == 'sudah')
                        <div class="alert alert-warning border-0 py-1 mt-2 mb-0" style="font-size: 0.75rem;">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            <strong>Info:</strong> Memilih faktur dari rekap yang sama akan mengupdate rekap tersebut.
                            Memilih faktur dari rekap berbeda akan membuat rekap baru.
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- MODAL KONFIRMASI --}}
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--primary-color); border-bottom: none;">
                <h5 class="modal-title text-white">
                    <i class="bi bi-calculator me-2"></i>Konfirmasi Rekap
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-2">
                    <i class="bi bi-calculator fs-1 text-primary"></i>
                </div>
                <p class="text-center mb-2 fw-semibold" id="modalAction">Simpan rekap keuangan?</p>

                <div class="bg-light p-2 rounded">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Tanggal</small>
                        <small class="fw-semibold" id="modalTanggal">{{ date('d/m/Y') }}</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Kategori</small>
                        <small class="fw-semibold" id="modalKategori">{{ $kategoris->find(request('kategori_id'))->nama_kategori ?? '-' }}</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Total Faktur</small>
                        <small class="fw-semibold" id="modalTotalFaktur">Rp 0</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Total STCK</small>
                        <small class="fw-semibold" id="modalTotalStck">Rp 0</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary" id="modalMutasiLabel">Mutasi (+)</small>
                        <small class="fw-semibold" id="modalMutasi">Rp 0</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Transfer</small>
                        <small class="fw-semibold" id="modalTransfer">Rp 0</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-secondary">Sisa Lama</small>
                        <small class="fw-semibold" id="modalSisaLama">Rp 0</small>
                    </div>
                    <div class="d-flex justify-content-between mt-2 pt-2 border-top">
                        <small class="text-secondary">Hasil</small>
                        <small class="fw-bold" id="modalResult">Rp 0</small>
                    </div>
                </div>

                {{-- INFO TAMBAHAN UNTUK REKAP ULANG --}}
                <div id="modalRekapInfo" class="mt-2 d-none">
                    <hr class="my-1">
                    <small class="text-warning d-block">
                        <i class="bi bi-arrow-repeat me-1"></i>
                        <span id="modalRekapText">Akan mengupdate rekap yang sudah ada</span>
                    </small>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-sm btn-primary" id="confirmSubmit">
                    <i class="bi bi-save me-1"></i>Ya, Simpan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- TEMPLATE STCK UNTUK CLONING --}}
<div id="stckTemplate" class="d-none">
    <div class="stck-item">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="flex: 1;">
                <select class="form-select form-select-sm stck-select">
                    <option value="">-- Pilih STCK --</option>
                    @if(request('kategori_id') && !$biayaStcks->isEmpty())
                        @foreach($biayaStcks as $biaya)
                        <option value="{{ $biaya->id }}"
                                data-harga="{{ $biaya->harga }}"
                                data-wilayah="{{ $biaya->wilayah->nama_wilayah ?? 'Umum' }}"
                                data-tipe="{{ $biaya->jenis }}">
                            [{{ $biaya->jenis == 'cetak' ? 'CETAK' : 'MANUAL' }}] {{ $biaya->wilayah->nama_wilayah ?? 'Umum' }} - Rp {{ number_format($biaya->harga, 0, ',', '.') }}
                        </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div style="width: 70px;">
                <input type="number"
                       class="form-control form-control-sm stck-qty"
                       min="1"
                       value="1"
                       placeholder="Qty">
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger remove-stck-btn py-0 px-2">
                <i class="bi bi-x"></i>
            </button>
        </div>
        <div class="stck-info small text-secondary d-none">
            <span class="stck-wilayah"></span> ·
            <span class="stck-tipe-badge"></span> ·
            Rp <span class="stck-harga"></span>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // ============================================
    // FORMAT & PARSE RUPIAH
    // ============================================
    function formatRupiah(angka) {
        if (angka === undefined || angka === null) angka = 0;
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function formatRupiahInput(angka) {
        if (!angka) return '';
        angka = angka.toString().replace(/[^0-9]/g, '');
        return angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function parseRupiah(rupiah) {
        if (!rupiah) return 0;
        const numberString = rupiah.toString().replace(/[^0-9-]/g, '');
        return parseInt(numberString) || 0;
    }

    // ============================================
    // FILTER WILAYAH BERANAK
    // ============================================
    function loadWilayahBeranak(wilayahId) {
        const $wbFilter = $('#wilayahBeranakFilter');

        if (!wilayahId) {
            $wbFilter.html('<option value="">Semua Wilayah Beranak</option>').prop('disabled', true);
            return;
        }

        $wbFilter.html('<option value="">Loading...</option>').prop('disabled', true);

        $.ajax({
            url: '{{ route("admin.rekap.getWilayahBeranak") }}',
            type: 'GET',
            data: { wilayah_id: wilayahId },
            dataType: 'json',
            success: function(res) {
                $wbFilter.html('<option value="">Semua Wilayah Beranak</option>').prop('disabled', false);

                if (res.wilayahBeranaks && res.wilayahBeranaks.length > 0) {
                    $.each(res.wilayahBeranaks, function(i, item) {
                        $wbFilter.append(`<option value="${item.id}">${item.nama_wilayah_beranak}</option>`);
                    });
                } else {
                    $wbFilter.html('<option value="">Tidak ada wilayah beranak</option>').prop('disabled', true);
                }
            },
            error: function() {
                $wbFilter.html('<option value="">Error loading data</option>').prop('disabled', true);
            }
        });
    }

    $('#kategoriFilter, #wilayahFilter, #statusRekapFilter').change(function() {
        $('#filterForm').submit();
    });

    $('#wilayahFilter').change(function() {
        loadWilayahBeranak($(this).val());
    });

    // ============================================
    // STCK MANAGEMENT
    // ============================================
    let stckCounter = 0;

    function loadStckOptions() {
        const kategoriId = $('#kategoriFilter').val();
        const wilayahId = $('#wilayahFilter').val();

        if (!kategoriId) {
            $('#addStckBtn').prop('disabled', true);
            return;
        }

        $.ajax({
            url: '{{ route("admin.rekap.getStckByFilter") }}',
            type: 'GET',
            data: {
                kategori_id: kategoriId,
                wilayah_id: wilayahId || ''
            },
            dataType: 'json',
            success: function(response) {
                let options = '<option value="">-- Pilih STCK --</option>';
                $.each(response, function(i, item) {
                    options += `<option value="${item.id}"
                        data-harga="${item.harga}"
                        data-wilayah="${item.wilayah}"
                        data-tipe="${item.tipe}">
                        ${item.text}
                    </option>`;
                });

                $('.stck-select').each(function() {
                    const currentVal = $(this).val();
                    $(this).html(options);
                    if (currentVal) {
                        $(this).val(currentVal).trigger('change');
                    }
                });

                $('#stckTemplate .stck-select').html(options);
            }
        });
    }

    function addStckItem() {
        const $template = $('#stckTemplate').children().first().clone();
        const uniqueId = 'stck_' + (stckCounter++);

        $template.find('.stck-select').val('');
        $template.find('.stck-qty').val(1);
        $template.find('.stck-info').addClass('d-none');
        $template.find('input[type="hidden"]').remove();

        $('#stckItemsContainer').append($template);
        updateCalculation();
    }

    if ($('#kategoriFilter').val()) {
        loadStckOptions();
    }

    $('#addStckBtn').click(function() {
        addStckItem();
    });

    $(document).on('change', '.stck-select', function() {
        const $item = $(this).closest('.stck-item');
        const $selected = $(this).find('option:selected');
        const stckId = $selected.val();

        $item.find('input[name^="stck["]').remove();

        if (stckId) {
            const harga = $selected.data('harga');
            const wilayah = $selected.data('wilayah');
            const tipe = $selected.data('tipe');
            const tipeText = tipe === 'cetak' ? 'CETAK' : 'MANUAL';

            $item.find('.stck-info').removeClass('d-none');
            $item.find('.stck-wilayah').text(wilayah);
            $item.find('.stck-harga').text(formatRupiah(harga));
            $item.find('.stck-tipe-badge').html(`<span class="badge bg-${tipe === 'cetak' ? 'info' : 'warning'}">${tipeText}</span>`);
        } else {
            $item.find('.stck-info').addClass('d-none');
        }
        updateCalculation();
    });

    $(document).on('input', '.stck-qty', function() {
        updateCalculation();
    });

    $(document).on('click', '.remove-stck-btn', function() {
        $(this).closest('.stck-item').remove();
        updateCalculation();
    });

    // ============================================
    // MUTASI TYPE TOGGLE
    // ============================================
    let mutasiType = 'plus';
    $('#toggleMutasiType').click(function() {
        if (mutasiType === 'plus') {
            mutasiType = 'minus';
            $('#mutasiIcon').removeClass('bi-plus').addClass('bi-dash');
            $('#mutasiInfo').text('(-) Kurang');
            $('#mutasiPreview').removeClass('text-info').addClass('text-danger');
            $(this).removeClass('btn-outline-secondary').addClass('btn-outline-danger');
        } else {
            mutasiType = 'plus';
            $('#mutasiIcon').removeClass('bi-dash').addClass('bi-plus');
            $('#mutasiInfo').text('(+) Tambah');
            $('#mutasiPreview').removeClass('text-danger').addClass('text-info');
            $(this).removeClass('btn-outline-danger').addClass('btn-outline-secondary');
        }
        updateCalculation();
    });

    // ============================================
    // INPUT FORMATTING
    // ============================================
    $(document).on('input', '.input-rupiah', function() {
        const formatted = formatRupiahInput($(this).val());
        $(this).val(formatted);
        updateCalculation();
    });

    // ============================================
    // SELECT ALL FAKTUR
    // ============================================
    $('#selectAllFaktur').change(function() {
        $('.faktur-checkbox').prop('checked', $(this).is(':checked'));
        updateCalculation();
    });

    $(document).on('change', '.faktur-checkbox', function() {
        updateCalculation();
        const totalCheckboxes = $('.faktur-checkbox').length;
        const checkedCheckboxes = $('.faktur-checkbox:checked').length;
        $('#selectAllFaktur').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
    });

    // ============================================
    // CALCULATION - UPDATE SEMUA DISPLAY
    // ============================================
    function updateCalculation() {
        let totalPajak = 0, totalAdm2 = 0, totalFaktur = 0, totalStck = 0;
        let rekapIds = new Set();

        $('.faktur-checkbox:checked').each(function() {
            const pajak = parseFloat($(this).data('pajak')) || 0;
            const adm2 = parseFloat($(this).data('adm2')) || 0;
            const total = parseFloat($(this).data('total')) || 0;
            const rekapId = $(this).data('rekap-id');

            totalPajak += pajak;
            totalAdm2 += adm2;
            totalFaktur += total;

            if (rekapId) {
                rekapIds.add(rekapId);
            }
        });

        $('.stck-item').each(function() {
            const $selected = $(this).find('.stck-select option:selected');
            if ($selected.val()) {
                const harga = parseFloat($selected.data('harga')) || 0;
                const qty = parseFloat($(this).find('.stck-qty').val()) || 0;
                totalStck += harga * qty;
            }
        });

        let transfer = parseRupiah($('#transferInput').val()) || 0;
        let sisaLama = parseRupiah($('#sisaLamaInput').val()) || 0;
        let mutasiValue = parseRupiah($('#mutasiInput').val()) || 0;
        let mutasi = mutasiType === 'minus' ? -mutasiValue : mutasiValue;

        const selectedCount = $('.faktur-checkbox:checked').length;

        $('#selectedCount, #selectedCountText').text(selectedCount);
        $('#totalPajakDisplay, #totalPajakResult').text('Rp ' + formatRupiah(totalPajak));
        $('#totalAdm2Display, #totalAdm2Result').text('Rp ' + formatRupiah(totalAdm2));
        $('#totalFakturDisplay').text('Rp ' + formatRupiah(totalFaktur));
        $('#totalStckDisplay, #totalStckResult').text('Rp ' + formatRupiah(totalStck));

        // Update mutasi preview
        const mutasiDisplay = mutasiType === 'minus' ? '- Rp ' + formatRupiah(Math.abs(mutasi)) : 'Rp ' + formatRupiah(mutasi);
        $('#mutasiResult').text(mutasiDisplay);
        $('#mutasiPreview').text(mutasiDisplay);

        if (mutasiType === 'minus') {
            $('#mutasiResult, #mutasiPreview').removeClass('text-info').addClass('text-danger');
        } else {
            $('#mutasiResult, #mutasiPreview').removeClass('text-danger').addClass('text-info');
        }

        $('#transferResult').text('Rp ' + formatRupiah(transfer));
        $('#sisaLamaResult').text('Rp ' + formatRupiah(sisaLama));

        const totalKeseluruhan = totalPajak + totalAdm2 + totalStck + mutasi;
        $('#totalKeseluruhanResult').text('Rp ' + formatRupiah(totalKeseluruhan));

        const totalWajib = totalFaktur + totalStck + mutasi;
        const totalMasuk = transfer + sisaLama;
        const selisih = totalMasuk - totalWajib;

        $('#totalWajibResult').text('Rp ' + formatRupiah(totalWajib));
        $('#totalMasukResult').text('Rp ' + formatRupiah(totalMasuk));

        if (selisih >= 0) {
            $('#sisaUangContainer').removeClass('d-none');
            $('#sisaKurangContainer').addClass('d-none');
            $('#sisaUangResult').text('Rp ' + formatRupiah(selisih));
        } else {
            $('#sisaUangContainer').addClass('d-none');
            $('#sisaKurangContainer').removeClass('d-none');
            $('#sisaKurangResult').text('Rp ' + formatRupiah(Math.abs(selisih)));
        }

        const tanggal = $('#tanggalInput').val();
        const kategoriId = $('#kategoriIdHidden').val();
        const transferValid = transfer >= 0;
        const sisaLamaValid = sisaLama >= 0;

        $('#submitButton').prop('disabled', !(selectedCount > 0 && tanggal && transferValid && sisaLamaValid && kategoriId));

        // Update tombol submit text berdasarkan jumlah rekap ID
        if (rekapIds.size === 1) {
            $('#submitButton').html('<i class="bi bi-arrow-repeat me-1"></i>Update Rekap');
        } else if (rekapIds.size > 1) {
            $('#submitButton').html('<i class="bi bi-plus-circle me-1"></i>Buat Rekap Baru (Campuran)');
        } else {
            $('#submitButton').html('<i class="bi bi-save me-1"></i>Simpan Rekap');
        }
    }

    // ============================================
    // FORM SUBMIT
    // ============================================
    $('#rekapForm').submit(function(e) {
        e.preventDefault();

        $('input[name^="stck["]').remove();

        $('.stck-item').each(function() {
            const $select = $(this).find('.stck-select');
            const $selected = $select.find('option:selected');
            const stckId = $selected.val();

            if (stckId) {
                const qty = $(this).find('.stck-qty').val() || 1;
                $(this).append(`
                    <input type="hidden" name="stck[${stckId}][id]" value="${stckId}">
                    <input type="hidden" name="stck[${stckId}][qty]" value="${qty}">
                `);
            }
        });

        $('#transferNumeric').val(parseRupiah($('#transferInput').val()));
        $('#sisaLamaNumeric').val(parseRupiah($('#sisaLamaInput').val()));

        let mutasiValue = parseRupiah($('#mutasiInput').val()) || 0;
        $('#mutasiNumeric').val(mutasiType === 'minus' ? -mutasiValue : mutasiValue);

        // Hitung total untuk modal
        let totalFaktur = 0, totalStck = 0;
        let rekapIds = new Set();

        $('.faktur-checkbox:checked').each(function() {
            totalFaktur += parseFloat($(this).data('total')) || 0;
            const rekapId = $(this).data('rekap-id');
            if (rekapId) {
                rekapIds.add(rekapId);
            }
        });

        $('.stck-item').each(function() {
            const $selected = $(this).find('.stck-select option:selected');
            if ($selected.val()) {
                const harga = parseFloat($selected.data('harga')) || 0;
                const qty = parseFloat($(this).find('.stck-qty').val()) || 0;
                totalStck += harga * qty;
            }
        });

        // Update modal
        const tanggal = $('#tanggalInput').val();
        $('#modalTanggal').text(tanggal ? new Date(tanggal).toLocaleDateString('id-ID') : '-');
        $('#modalKategori').text($('#kategoriFilter option:selected').text() || '-');
        $('#modalTotalFaktur').text('Rp ' + formatRupiah(totalFaktur));
        $('#modalTotalStck').text('Rp ' + formatRupiah(totalStck));

        const mutasiModal = mutasiType === 'minus' ? '- Rp ' + formatRupiah(mutasiValue) : 'Rp ' + formatRupiah(mutasiValue);
        $('#modalMutasiLabel').text(mutasiType === 'minus' ? 'Mutasi (-)' : 'Mutasi (+)');
        $('#modalMutasi').text(mutasiModal);

        const transferValue = parseRupiah($('#transferInput').val());
        const sisaLamaValue = parseRupiah($('#sisaLamaInput').val());
        $('#modalTransfer').text('Rp ' + formatRupiah(transferValue));
        $('#modalSisaLama').text('Rp ' + formatRupiah(sisaLamaValue));

        const totalWajib = totalFaktur + totalStck + (mutasiType === 'minus' ? -mutasiValue : mutasiValue);
        const totalMasuk = transferValue + sisaLamaValue;
        const selisih = totalMasuk - totalWajib;

        const resultText = selisih >= 0 ? 'Sisa: Rp ' + formatRupiah(selisih) : 'Kurang: Rp ' + formatRupiah(Math.abs(selisih));
        $('#modalResult').text(resultText)
            .removeClass('text-success text-danger')
            .addClass(selisih >= 0 ? 'text-success' : 'text-danger');

        // Update action text
        if (rekapIds.size === 1) {
            $('#modalAction').text('Update rekap keuangan?');
            $('#modalRekapText').text('Akan mengupdate rekap yang sudah ada');
            $('#modalRekapInfo').removeClass('d-none');
        } else if (rekapIds.size > 1) {
            $('#modalAction').text('Buat rekap baru?');
            $('#modalRekapText').text('Faktur dari rekap berbeda akan digabung ke rekap baru');
            $('#modalRekapInfo').removeClass('d-none');
        } else {
            $('#modalAction').text('Simpan rekap keuangan?');
            $('#modalRekapInfo').addClass('d-none');
        }

        $('#confirmModal').modal('show');
    });

    $('#confirmSubmit').click(function() {
        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');
        $('#rekapForm').off('submit').submit();
    });

    // ============================================
    // INITIALIZE
    // ============================================
    @if(request('kategori_id') && !$biayaStcks->isEmpty())
        if ($('#stckItemsContainer').children().length === 0) {
            addStckItem();
        }
    @endif

    updateCalculation();

    const initialWilayahId = $('#wilayahFilter').val();
    if (initialWilayahId) {
        loadWilayahBeranak(initialWilayahId);
    }

    // Auto submit saat enter di search
    $('#searchInput').keypress(function(e) {
        if (e.which === 13) {
            $('#filterForm').submit();
        }
    });
});
</script>
@endpush

@endsection
