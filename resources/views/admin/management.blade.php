@extends('layouts.app')

@section('title', 'Management Samsat')

<style>
    /* ==========================================
       GLOBAL FONT SIZING - KONSISTEN DENGAN DASHBOARD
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

    /* BADGE */
    .badge, .badge * {
        font-size: 0.8rem !important;
        font-weight: normal !important;
        padding: 0.25rem 0.5rem !important;
    }

    /* BUTTON */
    .btn {
        font-size: 0.85rem !important;
    }
    .btn-sm {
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
    }

    /* INPUT GROUP */
    .input-group-text {
        font-size: 0.8rem !important;
        padding: 0.3rem 0.5rem !important;
    }

    /* TEXT UTILITY */
    .text-secondary {
        font-size: 0.85rem !important;
    }
    small, .small {
        font-size: 0.8rem !important;
    }
    .fs-6 {
        font-size: 1rem !important;
    }
    .fs-7 {
        font-size: 0.85rem !important;
    }
    .fs-8 {
        font-size: 0.8rem !important;
    }

    /* CARD STYLING */
    .card {
        border: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        margin-bottom: 0.75rem;
    }
    .card-body {
        padding: 0.75rem !important;
    }
    .card-header {
        padding: 0.6rem 0.75rem !important;
        background: white !important;
        border-bottom: 1px solid #e5e7eb !important;
    }

    /* SUMMARY ITEMS */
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

    /* BREADCRUMB */
    .breadcrumb {
        font-size: 0.85rem !important;
    }

    /* ALERT */
    .alert {
        padding: 0.5rem 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.9rem !important;
    }

    /* ==========================================
       FIX MODAL POSITION - PAS DI TENGAH
       ========================================== */
    .modal {
        z-index: 1060 !important;
        padding-right: 0 !important;
        overflow-y: auto;
    }

    .modal-dialog {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100% - 1rem);
        margin: 0.5rem auto;
        position: relative;
        pointer-events: none;
    }

    .modal-content {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.2);
        width: 100%;
        pointer-events: auto;
    }

    @media (min-width: 576px) {
        .modal-dialog {
            min-height: calc(100% - 3.5rem);
            margin: 1.75rem auto;
        }
    }

    /* Modal sizes - CENTERED */
    .modal-dialog.modal-sm {
        max-width: 350px;
    }

    .modal-dialog.modal-md {
        max-width: 550px;
    }

    .modal-dialog.modal-lg {
        max-width: 800px;
    }

    .modal-dialog.modal-xl {
        max-width: 1140px;
    }

    /* Vertically centered for all screen sizes */
    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 1rem);
    }

    @media (min-width: 576px) {
        .modal-dialog-centered {
            min-height: calc(100% - 3.5rem);
        }
    }

    /* Modal header styling */
    .modal-header {
        border-radius: 0.5rem 0.5rem 0 0 !important;
        padding: 0.75rem 1rem !important;
    }

    .modal-body {
        padding: 1rem !important;
    }

    .modal-footer {
        padding: 0.75rem 1rem !important;
        border-top: none !important;
    }

    /* Modal backdrop */
    .modal-backdrop {
        z-index: 1050 !important;
    }

    /* Modal open body fix */
    .modal-open .select2-container--open {
        z-index: 1063 !important;
    }

    .modal-open .select2-dropdown {
        z-index: 1064 !important;
    }

    /* ==========================================
       FIX PAGINATION - RAPIH DAN RESPONSIVE
       ========================================== */
    .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 3px;
        margin: 0;
        padding: 0;
        justify-content: flex-end;
    }

    .page-item {
        list-style: none;
        margin: 0;
    }

    .page-link {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0.375rem 0.75rem;
        font-size: 0.85rem !important;
        font-weight: 500;
        border: 1px solid #e5e7eb;
        background-color: white;
        color: #1f2937;
        border-radius: 8px !important;
        transition: all 0.2s ease;
        margin: 0 1px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }

    .page-link:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
        color: var(--primary);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
        box-shadow: 0 4px 8px rgba(10, 92, 140, 0.25);
        z-index: 3;
        font-weight: 600;
    }

    .page-item.disabled .page-link {
        background-color: #f9fafb;
        border-color: #e5e7eb;
        color: #9ca3af;
        pointer-events: none;
        opacity: 0.7;
        transform: none;
        box-shadow: none;
    }

    /* Pagination icons */
    .page-link i {
        font-size: 0.85rem;
    }

    /* Pagination wrapper */
    .pagination-wrapper {
        display: flex;
        justify-content: flex-end;
        overflow-x: auto;
        padding: 0.25rem 0;
        max-width: 100%;
        -webkit-overflow-scrolling: touch;
    }

    .pagination-wrapper::-webkit-scrollbar {
        height: 3px;
    }

    .pagination-wrapper::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 10px;
    }

    /* ==========================================
       SELECT2 - UKURAN KECIL (DASHBOARD STYLE)
       ========================================== */
    .select2-container--bootstrap-5 .select2-selection {
        min-height: 32px !important;
        padding: 0.2rem 0.4rem !important;
        font-size: 0.85rem !important;
        border-radius: 0.2rem !important;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 1.5 !important;
        padding-left: 0 !important;
        font-size: 0.85rem !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        border: 1px solid #e5e7eb !important;
        border-radius: 0.2rem !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
        font-size: 0.85rem !important;
        z-index: 9999 !important;
    }

    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        border: 1px solid #e5e7eb !important;
        border-radius: 0.2rem !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.85rem !important;
    }

    .select2-container--bootstrap-5 .select2-selection__placeholder {
        font-size: 0.85rem !important;
    }

    .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.85rem !important;
        padding: 0.25rem 0.5rem !important;
    }

    /* ==========================================
       WARNA (TETAP PERTAHANKAN, CUMA RAPIHIN)
       ========================================== */
    :root {
        --primary: #0a5c8c;
        --secondary: #4b5563;
        --success: #0e7c4a;
        --danger: #a12b2b;
        --warning: #9a5c0e;
        --info: #0a6a74;
        --light: #f9fafb;
        --dark: #111827;
    }

    .text-primary { color: var(--primary) !important; }
    .text-success { color: var(--success) !important; }
    .text-danger { color: var(--danger) !important; }
    .text-warning { color: var(--warning) !important; }
    .text-info { color: var(--info) !important; }
    .text-secondary { color: var(--secondary) !important; }

    .bg-primary { background-color: var(--primary) !important; }
    .bg-success { background-color: var(--success) !important; }
    .bg-danger { background-color: var(--danger) !important; }
    .bg-warning { background-color: var(--warning) !important; }
    .bg-info { background-color: var(--info) !important; }
    .bg-light { background-color: var(--light) !important; }
    .bg-purple { background-color: #7c3aed !important; }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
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
       CHECKBOX
       ========================================== */
    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(10, 92, 140, 0.25);
    }

    /* ==========================================
       RESPONSIVE PAGINATION
       ========================================== */
    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }

        * {
            font-size: 0.9rem !important;
        }

        h1, h2, h3, h4, h5, h6 {
            font-size: 0.95rem !important;
        }

        .btn-sm {
            font-size: 0.75rem !important;
            padding: 0.2rem 0.4rem !important;
        }

        /* Mobile table */
        .table thead {
            display: none;
        }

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

        .table tbody td:last-child {
            border-bottom: none;
        }

        .table tbody td:before {
            content: attr(data-label);
            position: absolute;
            left: 0.5rem;
            width: 40%;
            text-align: left;
            font-weight: 600;
            font-size: 0.75rem !important;
        }

        /* Responsive pagination */
        .pagination {
            justify-content: center;
            gap: 2px;
        }

        .page-link {
            min-width: 34px;
            height: 34px;
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem !important;
        }

        .pagination-wrapper {
            width: 100%;
            justify-content: center;
        }

        /* Sembunyikan beberapa item di mobile */
        .page-item:not(:first-child):not(:nth-child(2)):not(:nth-child(3)):not(.active):not(:nth-last-child(2)):not(:last-child):not(.disabled) {
            display: none;
        }

        /* Show ellipsis */
        .page-item.disabled {
            display: list-item !important;
        }
    }

    /* ==========================================
       OVERRIDE INLINE STYLES
       ========================================== */
    [style*="font-size"] {
        font-size: 0.95rem !important;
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

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h4 class="mb-0 fw-semibold" style="font-size: 1rem;">
                Management Transaksi Samsat
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
                    <li class="breadcrumb-item active">Transaksi</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-1 gap-md-2">
            {{-- Tombol Delete Multiple --}}
            <button class="btn btn-sm btn-danger d-flex align-items-center gap-1"
                    id="btnDeleteMultiple"
                    disabled
                    data-bs-toggle="modal"
                    data-bs-target="#deleteMultipleModal">
                <i class="bi bi-trash"></i>
                <span class="d-none d-sm-inline">Hapus</span>
                <span class="badge bg-white text-danger ms-1" id="selectedCount">0</span>
            </button>

            {{-- Tombol Tambah Faktur --}}
            <button class="btn btn-sm btn-primary d-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#modalFaktur">
                <i class="bi bi-plus-circle"></i>
                <span class="d-none d-sm-inline">Tambah</span>
            </button>
        </div>
    </div>

    {{-- FILTER FORM dengan Searchable Dropdown --}}
    <form method="GET" class="card border-0 mb-3" id="filterForm">
        <div class="card-body p-2">
            <div class="row g-1 align-items-end">
                {{-- Search --}}
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <label class="form-label mb-0">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           value="{{ request('search') }}"
                           placeholder="Nama / No Mesin / No Polisi"
                           id="searchInput">
                </div>

                {{-- Dealer dengan Select2 --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-2">
                    <label class="form-label mb-0">Dealer</label>
                    <select name="dealer_id" class="form-select form-select-sm select2-filter" id="dealerFilter">
                        <option value="">Semua</option>
                        @foreach($dealers as $d)
                            <option value="{{ $d->id }}" {{ request('dealer_id') == $d->id ? 'selected' : '' }}>
                                {{ $d->nama_dealer }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Type dengan Select2 --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-2">
                    <label class="form-label mb-0">Type</label>
                    <select name="type_id" class="form-select form-select-sm select2-filter" id="typeFilter">
                        <option value="">Semua</option>
                        @foreach($types as $t)
                            <option value="{{ $t->id }}" {{ request('type_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->nama_type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Wilayah dengan Select2 --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-2">
                    <label class="form-label mb-0">Wilayah</label>
                    <select name="wilayah_id" class="form-select form-select-sm select2-filter" id="wilayahFilter">
                        <option value="">Semua</option>
                        @foreach($wilayahs as $w)
                            <option value="{{ $w->id }}" {{ request('wilayah_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->nama_wilayah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Wilayah Beranak dengan Select2 - DYNAMIC DEPENDENT --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-2">
                    <label class="form-label mb-0">Wilayah²</label>
                    <select name="wilayah_beranak_id" class="form-select form-select-sm select2-filter" id="wilayahBeranakFilter"
                            {{ !request('wilayah_id') ? 'disabled' : '' }}>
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

                {{-- Status dengan Select2 --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-1">
                    <label class="form-label mb-0">Status</label>
                    <select name="status" class="form-select form-select-sm select2-filter" id="statusFilter">
                        <option value="">Semua</option>
                        <option value="belum_proses" {{ request('status')=='belum_proses'?'selected':'' }}>
                            Baru
                        </option>
                        <option value="proses" {{ request('status')=='proses'?'selected':'' }}>
                            Proses
                        </option>
                        <option value="stnk" {{ request('status')=='stnk'?'selected':'' }}>
                            STNK
                        </option>
                        <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>
                            Selesai
                        </option>
                    </select>
                </div>

                {{-- Tanggal Dari --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-1">
                    <label class="form-label mb-0">Dari</label>
                    <input type="date" name="tanggal_dari" class="form-control form-control-sm"
                           value="{{ request('tanggal_dari') }}" id="dateFrom">
                </div>

                {{-- Tanggal Sampai --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-1">
                    <label class="form-label mb-0">Sampai</label>
                    <input type="date" name="tanggal_sampai" class="form-control form-control-sm"
                           value="{{ request('tanggal_sampai') }}" id="dateTo">
                </div>

                {{-- Filter Button --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>

                {{-- Reset Button --}}
                <div class="col-6 col-sm-6 col-md-3 col-lg-1">
                    <a href="{{ route('admin.management.index') }}" class="btn btn-sm btn-secondary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{-- SUMMARY CARDS --}}
    <div class="row mb-3 g-1" id="summaryCards">
        <div class="col-12">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="row g-1 text-center" id="summaryLoading">
                        <div class="col-12 py-1">
                            <div class="spinner-border spinner-border-sm text-secondary"></div>
                            <small class="text-muted ms-1">Loading...</small>
                        </div>
                    </div>
                    <div class="row g-1" id="summaryContent" style="display: none;">
                        <div class="col-4 col-md-2">
                            <div class="summary-item">
                                <i class="bi bi-receipt text-primary"></i>
                                <div class="fw-bold" id="totalPajak">0</div>
                                <small>Pajak</small>
                            </div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="summary-item">
                                <i class="bi bi-cash-coin text-success"></i>
                                <div class="fw-bold" id="totalAdm">0</div>
                                <small>ADM</small>
                            </div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="summary-item">
                                <i class="bi bi-tools text-warning"></i>
                                <div class="fw-bold" id="totalJasa">0</div>
                                <small>Jasa</small>
                            </div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="summary-item">
                                <i class="bi bi-file-text text-secondary"></i>
                                <div class="fw-bold" id="totalStck">0</div>
                                <small>STCK</small>
                            </div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="summary-item">
                                <i class="bi bi-file-earmark-text text-danger"></i>
                                <div class="fw-bold" id="totalTransaksi">0</div>
                                <small>Transaksi</small>
                            </div>
                        </div>
                        <div class="col-4 col-md-2">
                            <div class="summary-item">
                                <i class="bi bi-calculator text-dark"></i>
                                <div class="fw-bold" id="totalKeseluruhan">0</div>
                                <small>Total</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card border-0">
        <div class="card-body p-0 p-md-2">
            @if($fakturs->isEmpty())
            {{-- TAMPILAN KOSONG DENGAN TOMBOL DI TENGAH --}}
            <div class="text-center py-4">
                <i class="bi bi-inbox fs-2 text-secondary"></i>
                <p class="mb-2">Tidak ada transaksi</p>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalFaktur">
                    <i class="bi bi-plus-circle"></i> Tambah Faktur
                </button>
            </div>
            @else
            {{-- TABEL JIKA ADA DATA --}}
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            {{-- Checkbox Header --}}
                            <th class="text-center" style="width: 40px;">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th class="text-center" style="width: 40px;">No</th>
                            <th>Nama</th>
                            <th>No Mesin</th>
                            <th>No Polisi</th>
                            <th>Type</th>
                            <th class="text-end">Pajak</th>
                            <th>Wilayah</th>
                            <th>BPKB</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fakturs as $i => $f)
                        <tr>
                            {{-- Checkbox per row --}}
                            <td class="text-center">
                                <div class="form-check">
                                    <input class="form-check-input row-checkbox" type="checkbox" value="{{ $f->id }}">
                                </div>
                            </td>
                            <td class="text-center text-secondary" data-label="No">{{ $fakturs->firstItem() + $i }}</td>
                            <td data-label="Nama">
                                <div class="fw-semibold">{{ $f->nama_pemilik }}</div>
                                @if($f->dealer)
                                <small class="text-secondary">{{ $f->dealer->nama_singkat }}</small>
                                @endif
                            </td>
                            <td data-label="No Mesin"><code>{{ $f->no_mesin }}</code></td>
                            <td data-label="No Polisi">
                                @if($f->stnk)
                                {{ $f->stnk->no_polisi }}
                                @else
                                -
                                @endif
                            </td>
                            <td data-label="Type">{{ $f->type->nama_type ?? '-' }}</td>
                            <td class="text-end" data-label="Pajak">
                                Rp {{ number_format($f->stnk->pajak ?? $f->pajak,0,',','.') }}
                                @if($f->stnk && $f->stnk->progresif_ke > 1)
                                <small class="text-danger d-block">Prog.{{ $f->stnk->progresif_ke }}</small>
                                @endif
                            </td>
                            <td data-label="Wilayah">
                                {{ $f->wilayah->nama_wilayah ?? '-' }}
                                @if($f->wilayahBeranak)
                                <small class="d-block text-secondary">{{ $f->wilayahBeranak->nama_wilayah_beranak }}</small>
                                @endif
                            </td>
                            <td data-label="BPKB">
                                @if($f->stnk && $f->stnk->bpkb)
                                {{ $f->stnk->bpkb->no_bpkb }}
                                @else
                                -
                                @endif
                            </td>
                            <td class="text-center" data-label="Status">
                                @if(!$f->proses)
                                    <span class="badge bg-secondary">Belum Proses</span>
                                @elseif(!$f->stnk)
                                    <span class="badge bg-warning">Proses</span>
                                @elseif(!$f->stnk->bpkb)
                                    <span class="badge bg-info">STNK</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>

                            {{-- ================ BAGIAN AKSI - YANG DIPERBAIKI ================ --}}
                            <td class="text-center" data-label="Aksi">
                                <div class="d-flex flex-wrap gap-1 justify-content-center" style="min-width: 180px;">

                                    {{-- 1. DETAIL BUTTON (SELALU TAMPIL) --}}
                                    <button class="btn btn-sm btn-outline-info d-flex align-items-center gap-1 py-1 px-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#detailModal{{ $f->id }}"
                                            title="Detail Transaksi">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    {{-- 2. EDIT FAKTUR BUTTON (TAMPIL JIKA BELUM PUNYA BPKB) --}}
                                    @if(!$f->stnk || ($f->stnk && !$f->stnk->bpkb))
                                    <button class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1 py-1 px-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editFaktur{{ $f->id }}"
                                            title="Edit Faktur">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @endif

                                    {{-- 3. PROSES BUTTON (TAMPIL JIKA BELUM ADA PROSES) --}}
                                    @if(!$f->proses)
                                    <form action="{{ route('admin.management.proses.store',$f->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1 py-1 px-2"
                                                title="Buat Proses" onclick="return confirm('Buat proses untuk faktur ini?')">
                                            <i class="bi bi-gear"></i>
                                        </button>
                                    </form>
                                    @endif

                                    {{-- 4. STNK BUTTON (TAMPIL JIKA SUDAH PROSES & BELUM STNK) --}}
                                    @if($f->proses && !$f->stnk)
                                    <button class="btn btn-sm btn-outline-info d-flex align-items-center gap-1 py-1 px-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalStnk{{ $f->id }}"
                                            title="Input STNK">
                                        <i class="bi bi-card-text"></i>
                                    </button>
                                    @endif

                                    {{-- 5. BPKB BUTTON (TAMPIL JIKA SUDAH STNK & BELUM BPKB) --}}
                                    @if($f->stnk && !$f->stnk->bpkb)
                                    <button class="btn btn-sm btn-outline-success d-flex align-items-center gap-1 py-1 px-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalBpkb{{ $f->stnk->id }}"
                                            title="Input BPKB">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </button>
                                    @endif

                                    {{-- 6. EDIT STNK BUTTON (TAMPIL JIKA SUDAH PUNYA STNK) --}}
                                    @if($f->stnk)
                                    <button class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1 py-1 px-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editStnk{{ $f->stnk->id }}"
                                            title="Edit STNK">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    @endif

                                    {{-- 7. EDIT BPKB BUTTON (TAMPIL JIKA SUDAH PUNYA BPKB) --}}
                                    @if($f->stnk && $f->stnk->bpkb)
                                    <button class="btn btn-sm btn-outline-success d-flex align-items-center gap-1 py-1 px-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editBpkb{{ $f->stnk->bpkb->id }}"
                                            title="Edit BPKB">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </button>
                                    @endif

                                    {{-- 8. DELETE BUTTON (TAMPIL JIKA BELUM PUNYA BPKB) --}}
                                    @if(!$f->stnk || ($f->stnk && !$f->stnk->bpkb))
                                    <form action="{{ route('admin.management.faktur.destroy', $f->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus faktur? Tindakan ini tidak dapat dibatalkan!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 py-1 px-2"
                                                title="Hapus Faktur">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                            {{-- ================ END BAGIAN AKSI ================ --}}

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION - VERSI DIPERBAIKI --}}
            @if($fakturs->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3 pt-3 border-top">
                <small class="text-secondary mb-2 mb-md-0">
                    <i class="bi bi-list-ul me-1"></i>
                    Menampilkan {{ $fakturs->firstItem() }} - {{ $fakturs->lastItem() }}
                    dari <strong>{{ $fakturs->total() }}</strong> transaksi
                </small>

                <div class="pagination-wrapper">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            {{-- First page --}}
                            @if($fakturs->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-label="First">
                                        <i class="bi bi-chevron-double-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $fakturs->url(1) }}" aria-label="First">
                                        <i class="bi bi-chevron-double-left"></i>
                                    </a>
                                </li>
                            @endif

                            {{-- Previous page --}}
                            @if($fakturs->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link" aria-label="Previous">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $fakturs->previousPageUrl() }}" aria-label="Previous">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                </li>
                            @endif

                            {{-- Pagination elements --}}
                            @php
                                $start = max(1, $fakturs->currentPage() - 2);
                                $end = min($start + 4, $fakturs->lastPage());
                                $start = max(1, $end - 4);
                            @endphp

                            @if($start > 1)
                                <li class="page-item">
                                    <a class="page-link" href="{{ $fakturs->url(1) }}">1</a>
                                </li>
                                @if($start > 2)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                            @endif

                            @for($i = $start; $i <= $end; $i++)
                                <li class="page-item {{ $fakturs->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $fakturs->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            @if($end < $fakturs->lastPage())
                                @if($end < $fakturs->lastPage() - 1)
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                @endif
                                <li class="page-item">
                                    <a class="page-link" href="{{ $fakturs->url($fakturs->lastPage()) }}">
                                        {{ $fakturs->lastPage() }}
                                    </a>
                                </li>
                            @endif

                            {{-- Next page --}}
                            @if($fakturs->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $fakturs->nextPageUrl() }}" aria-label="Next">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link" aria-label="Next">
                                        <i class="bi bi-chevron-right"></i>
                                    </span>
                                </li>
                            @endif

                            {{-- Last page --}}
                            @if($fakturs->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $fakturs->url($fakturs->lastPage()) }}" aria-label="Last">
                                        <i class="bi bi-chevron-double-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link" aria-label="Last">
                                        <i class="bi bi-chevron-double-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
            @endif
            @endif
        </div>
    </div>

</div>

{{-- MODAL DELETE MULTIPLE --}}
<div class="modal fade" id="deleteMultipleModal" tabindex="-1" aria-labelledby="deleteMultipleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--danger); border-bottom: none;">
                <h5 class="modal-title text-white" id="deleteMultipleModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-trash text-danger" style="font-size: 2.5rem;"></i>
                </div>
                <p class="text-center mb-1">
                    Hapus <strong id="deleteCount">0</strong> faktur terpilih?
                </p>
                <p class="text-center text-danger small mb-0">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan!
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-danger" id="confirmDeleteMultiple">
                    <i class="bi bi-trash me-1"></i>Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH FAKTUR --}}
<div class="modal fade" id="modalFaktur" tabindex="-1" aria-labelledby="modalFakturLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form method="POST" action="{{ route('admin.management.faktur.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header" style="background: var(--primary); border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalFakturLabel">
                        <i class="bi bi-file-plus me-2"></i>Tambah Faktur
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        {{-- BASIC INFO --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nama Pemilik *</label>
                            <input type="text" name="nama_pemilik" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">No Mesin *</label>
                            <input type="text" name="no_mesin" class="form-control form-control-sm" required>
                        </div>

                        {{-- DEPENDENT DROPDOWNS --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">Dealer *</label>
                            <select name="dealer_id" id="dealerSelect" class="form-select form-select-sm select2-modal" required>
                                <option value="">-- Pilih Dealer --</option>
                                @foreach($dealers as $d)
                                <option value="{{ $d->id }}">{{ $d->nama_dealer }} ({{ $d->nama_singkat }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Type *</label>
                            <select name="type_id" id="typeSelect" class="form-select form-select-sm select2-modal" required disabled>
                                <option value="">-- Pilih Dealer Dulu --</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label">Wilayah *</label>
                            <select name="wilayah_id" id="wilayahSelect" class="form-select form-select-sm select2-modal" required disabled>
                                <option value="">-- Pilih Dealer Dulu --</option>
                            </select>
                        </div>

                        {{-- WILAYAH BERANAK --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Wilayah²</label>
                            <select name="wilayah_beranak_id" id="wilayahBeranakSelect" class="form-select form-select-sm select2-modal" disabled>
                                <option value="">-- Pilih Wilayah² Dulu --</option>
                            </select>
                            <small class="text-secondary d-block mt-1">Opsional</small>
                        </div>

                        <hr class="my-2">

                        {{-- PREVIEW BIAYA --}}
                        <div class="col-12">
                            <h6 class="mb-2 fw-semibold" style="font-size: 0.85rem;">
                                <i class="bi bi-calculator me-2"></i>Perkiraan Biaya
                            </h6>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">Pajak</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="pajakPreview" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">ADM</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="admPreview" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">Jasa</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="jasaPreview" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">STCK</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="stckPreview" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        {{-- TOTAL --}}
                        <div class="col-12 mt-2">
                            <label class="form-label fw-semibold">Total Perkiraan</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-primary text-white">Rp</span>
                                <input type="text" id="totalPreview" class="form-control fw-bold bg-primary bg-opacity-10" readonly>
                            </div>
                            <small class="text-secondary d-block mt-1">*Perkiraan biaya awal</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Faktur</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- SEMUA MODAL DIPINDAHKAN KE LUAR TABLE --}}
@foreach($fakturs as $f)
{{-- MODAL DETAIL --}}
<div class="modal fade" id="detailModal{{ $f->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $f->id }}" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--info); border-bottom: none;">
                <h5 class="modal-title text-white" id="detailModalLabel{{ $f->id }}">
                    <i class="bi bi-info-circle me-2"></i>Detail Transaksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-12 col-md-6 mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Nama Pemilik</small>
                            <span class="fw-semibold">{{ $f->nama_pemilik }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">No Mesin</small>
                            <code>{{ $f->no_mesin }}</code>
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-12 col-md-6 mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Dealer</small>
                            <span class="fw-semibold">{{ $f->dealer->nama_dealer ?? '-' }}</span>
                            @if($f->dealer)
                            <small class="text-secondary d-block">{{ $f->dealer->nama_singkat }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Type</small>
                            <span class="fw-semibold">{{ $f->type->nama_type ?? '-' }}</span>
                            <small class="text-secondary d-block">Pajak Awal: Rp {{ number_format($f->type->pajak_normal ?? $f->pajak,0,',','.') }}</small>
                        </div>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-12 col-md-6 mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Wilayah</small>
                            <span class="fw-semibold">{{ $f->wilayah->nama_wilayah ?? '-' }}</span>
                            @if($f->wilayahBeranak)
                            <small class="text-secondary d-block">{{ $f->wilayahBeranak->nama_wilayah_beranak }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Tanggal Dibuat</small>
                            <span class="fw-semibold">{{ $f->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                @if($f->proses)
                <div class="alert alert-info border-0 py-2 mb-2">
                    <h6 class="mb-2 fw-semibold" style="font-size: 0.85rem;">
                        <i class="bi bi-calculator me-2"></i>Rincian Biaya Proses
                    </h6>
                    <div class="row g-1">
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">ADM1</small>
                            <span class="fw-semibold">Rp {{ number_format($f->proses->adm1,0,',','.') }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">ADM2</small>
                            <span class="fw-semibold">Rp {{ number_format($f->proses->adm2,0,',','.') }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">Jasa</small>
                            <span class="fw-semibold">Rp {{ number_format($f->proses->jasa,0,',','.') }}</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <small class="text-secondary d-block">STCK</small>
                            <span class="fw-semibold">Rp {{ number_format($f->proses->stck,0,',','.') }}</span>
                        </div>
                    </div>
                </div>
                @endif

                @if($f->stnk)
                <div class="alert alert-success border-0 py-2 mb-2">
                    <h6 class="mb-2 fw-semibold" style="font-size: 0.85rem;">
                        <i class="bi bi-card-checklist me-2"></i>Info STNK
                    </h6>
                    <div class="row g-1">
                        <div class="col-12 col-md-6">
                            <small class="text-secondary d-block">No Polisi</small>
                            <span class="fw-semibold">{{ $f->stnk->no_polisi }}</span>
                        </div>
                        <div class="col-12 col-md-6">
                            <small class="text-secondary d-block">Progresif Ke</small>
                            <span class="fw-semibold">{{ $f->stnk->progresif_ke }}</span>
                            @if($f->stnk->progresif_nominal > 0)
                            <span class="badge bg-danger ms-1">+{{ number_format($f->stnk->progresif_nominal,0,',','.') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="row g-1 mt-1">
                        <div class="col-12 col-md-6">
                            <small class="text-secondary d-block">Pajak Final</small>
                            <span class="fw-semibold">Rp {{ number_format($f->stnk->pajak,0,',','.') }}</span>
                        </div>
                        <div class="col-12 col-md-6">
                            <small class="text-secondary d-block">Total</small>
                            <span class="fw-semibold text-success">Rp {{ number_format($f->stnk->total,0,',','.') }}</span>
                        </div>
                    </div>
                    @if($f->stnk->tahun || $f->stnk->tahun_acc)
                    <div class="row g-1 mt-1">
                        @if($f->stnk->tahun)
                        <div class="col-12 col-md-6">
                            <small class="text-secondary d-block">Tahun</small>
                            <span>{{ $f->stnk->tahun }}</span>
                        </div>
                        @endif
                        @if($f->stnk->tahun_acc)
                        <div class="col-12 col-md-6">
                            <small class="text-secondary d-block">Tahun ACC</small>
                            <span>{{ $f->stnk->tahun_acc }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
                @endif

                @if($f->stnk && $f->stnk->bpkb)
                <div class="alert border-0 py-2" style="background-color: rgba(124, 58, 237, 0.05);">
                    <h6 class="mb-2 fw-semibold" style="font-size: 0.85rem; color: #7c3aed;">
                        <i class="bi bi-file-earmark-text me-2"></i>Info BPKB
                    </h6>
                    <div class="row">
                        <div class="col-12">
                            <small class="text-secondary d-block">No BPKB</small>
                            <span class="fw-semibold" style="color: #7c3aed;">{{ $f->stnk->bpkb->no_bpkb }}</span>
                        </div>
                    </div>
                </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                    <small class="text-secondary">
                        <i class="bi bi-clock me-1"></i>
                        Terakhir: {{ $f->updated_at->format('d/m/Y H:i') }}
                    </small>
                    @if($f->stnk && $f->stnk->bpkb)
                    <span class="badge bg-success">Transaksi Lengkap</span>
                    @endif
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL EDIT FAKTUR (TAMPIL JIKA BELUM PUNYA BPKB) --}}
@if(!$f->stnk || ($f->stnk && !$f->stnk->bpkb))
<div class="modal fade" id="editFaktur{{ $f->id }}" tabindex="-1" aria-labelledby="editFakturLabel{{ $f->id }}" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form method="POST" action="{{ route('admin.management.faktur.update', $f->id) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header" style="background: var(--info); border-bottom: none;">
                    <h5 class="modal-title text-white" id="editFakturLabel{{ $f->id }}">
                        <i class="bi bi-pencil-square me-2"></i>Edit Faktur
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        {{-- BASIC INFO --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nama Pemilik *</label>
                            <input type="text" name="nama_pemilik" class="form-control form-control-sm"
                                   value="{{ $f->nama_pemilik }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">No Mesin *</label>
                            <input type="text" name="no_mesin" class="form-control form-control-sm"
                                   value="{{ $f->no_mesin }}" required>
                        </div>

                        {{-- INFO DEALER (DISABLED) --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">Dealer</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-shop"></i>
                                </span>
                                <input type="text" class="form-control bg-light"
                                       value="{{ $f->dealer->nama_dealer ?? 'Tidak diketahui' }}" readonly>
                            </div>
                            <small class="text-secondary d-block mt-1">Dealer tidak bisa diubah</small>
                        </div>

                        {{-- TYPE --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">Type *</label>
                            <select name="type_id" id="editTypeSelect{{ $f->id }}" class="form-select form-select-sm select2-modal" required>
                                <option value="">-- Pilih Type --</option>
                                @foreach($types->where('merk_id', $f->dealer->merk_id ?? null) as $t)
                                <option value="{{ $t->id }}" {{ $f->type_id == $t->id ? 'selected' : '' }}
                                        data-pajak="{{ $t->pajak_normal ?? 0 }}">
                                    {{ $t->nama_type }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- WILAYAH --}}
                        <div class="col-12 col-md-4">
                            <label class="form-label">Wilayah *</label>
                            <select name="wilayah_id" id="editWilayahSelect{{ $f->id }}" class="form-select form-select-sm select2-modal" required>
                                <option value="">-- Pilih Wilayah --</option>
                                @foreach($wilayahs as $w)
                                @php
                                    $wilayahBiaya = \App\Models\WilayahBiayaDealer::where('dealer_id', $f->dealer_id)
                                        ->where('wilayah_id', $w->id)
                                        ->first();
                                @endphp
                                <option value="{{ $w->id }}"
                                        {{ $f->wilayah_id == $w->id ? 'selected' : '' }}
                                        data-adm="{{ $wilayahBiaya->adm ?? 0 }}"
                                        data-jasa="{{ $wilayahBiaya->jasa ?? 0 }}"
                                        data-stck="{{ $wilayahBiaya->stck ?? 0 }}">
                                    {{ $w->nama_wilayah }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- WILAYAH BERANAK --}}
                        <div class="col-12 col-md-6">
                            <label class="form-label">Wilayah²</label>
                            @php
                                $wilayahBeranaks = \App\Models\WilayahBeranak::where('wilayah_id', $f->wilayah_id)->orderBy('nama_wilayah_beranak')->get();
                            @endphp
                            <select name="wilayah_beranak_id" id="editWilayahBeranakSelect{{ $f->id }}" class="form-select form-select-sm select2-modal">
                                <option value="">-- Pilih Wilayah² Dulu --</option>
                                @foreach($wilayahBeranaks as $wb)
                                    <option value="{{ $wb->id }}" {{ $f->wilayah_beranak_id == $wb->id ? 'selected' : '' }}>
                                        {{ $wb->nama_wilayah_beranak }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-secondary d-block mt-1">Opsional</small>
                        </div>

                        <hr class="my-2">

                        {{-- PREVIEW BIAYA --}}
                        <div class="col-12">
                            <h6 class="mb-2 fw-semibold" style="font-size: 0.85rem;">
                                <i class="bi bi-calculator me-2"></i>Perkiraan Biaya
                            </h6>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">Pajak</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="editPajakPreview{{ $f->id }}" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">ADM</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="editAdmPreview{{ $f->id }}" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">Jasa</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="editJasaPreview{{ $f->id }}" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label">STCK</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="editStckPreview{{ $f->id }}" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        {{-- TOTAL --}}
                        <div class="col-12 mt-2">
                            <label class="form-label fw-semibold">Total Perkiraan</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-primary text-white">Rp</span>
                                <input type="text" id="editTotalPreview{{ $f->id }}" class="form-control fw-bold bg-primary bg-opacity-10" readonly>
                            </div>
                            <small class="text-secondary d-block mt-1">*Perkiraan biaya awal</small>
                        </div>

                        {{-- INFO TAMBAHAN --}}
                        <div class="col-12 mt-2">
                            <div class="alert alert-info border-0 py-2 mb-0">
                                <h6 class="mb-1 fw-semibold" style="font-size: 0.8rem;">
                                    <i class="bi bi-info-circle me-2"></i>Informasi
                                </h6>
                                <small class="text-secondary d-block">
                                    • Faktur dibuat: {{ $f->created_at->format('d/m/Y H:i') }}<br>
                                    • Terakhir update: {{ $f->updated_at->format('d/m/Y H:i') }}<br>
                                    • Dealer: {{ $f->dealer->nama_dealer ?? 'Tidak diketahui' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Update Faktur</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- MODAL STNK (CREATE) - HANYA TAMPIL JIKA ADA PROSES --}}
@if($f->proses && !$f->stnk)
<div class="modal fade" id="modalStnk{{ $f->id }}" tabindex="-1" aria-labelledby="modalStnkLabel{{ $f->id }}" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form method="POST" action="{{ route('admin.management.stnk.store',$f->id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header" style="background: var(--info); border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalStnkLabel{{ $f->id }}">
                        <i class="bi bi-card-text me-2"></i>Input STNK
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-12 col-md-6 mb-2">
                            <div class="bg-light p-2 rounded">
                                <small class="text-secondary d-block">Nama Pemilik</small>
                                <span class="fw-semibold">{{ $f->nama_pemilik }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="bg-light p-2 rounded">
                                <small class="text-secondary d-block">No Mesin</small>
                                <code>{{ $f->no_mesin }}</code>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label">No Polisi *</label>
                            <input type="text" name="no_polisi" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Progresif Ke</label>
                            <select name="progresif_ke" id="progresifKe{{ $f->id }}" class="form-select form-select-sm" required>
                                <option value="1">1 (Normal)</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Pajak Awal</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="text" id="pajakAwalDisplay{{ $f->id }}"
                                       class="form-control bg-light"
                                       value="{{ number_format($f->type->pajak_normal ?? $f->pajak,0,',','.') }}"
                                       readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-md-6" id="pajakInputContainer{{ $f->id }}">
                            <label class="form-label">Pajak Final *</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="pajak" id="pajakInput{{ $f->id }}"
                                       class="form-control"
                                       value="{{ $f->type->pajak_normal ?? $f->pajak }}">
                            </div>
                            <small class="text-secondary" id="pajakHelper{{ $f->id }}">Masukkan pajak final</small>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" class="form-control form-control-sm"
                                min="2000" max="2050" placeholder="YYYY">
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label">Tahun ACC</label>
                            <input type="number" name="tahun_acc" class="form-control form-control-sm"
                                min="2000" max="2050" placeholder="YYYY">
                        </div>
                    </div>

                    <div class="alert alert-info border-0 py-2 mb-0">
                        <h6 class="mb-1 fw-semibold" style="font-size: 0.8rem;">
                            <i class="bi bi-calculator me-2"></i>Perhitungan Biaya
                        </h6>
                        <div class="row g-1">
                            <div class="col-4">
                                <small class="text-secondary d-block">Pajak</small>
                                <span class="fw-semibold" id="pajakDisplay{{ $f->id }}">{{ number_format($f->type->pajak_normal ?? $f->pajak,0,',','.') }}</span>
                            </div>
                            <div class="col-4">
                                <small class="text-secondary d-block">ADM + Jasa</small>
                                <span class="fw-semibold">{{ number_format(($f->proses->adm1 ?? 0) + ($f->proses->jasa ?? 0),0,',','.') }}</span>
                            </div>
                            <div class="col-4">
                                <small class="text-secondary d-block">STCK</small>
                                <span class="fw-semibold">{{ number_format($f->proses->stck ?? 0,0,',','.') }}</span>
                            </div>
                        </div>
                        <div class="mt-1 pt-1 border-top">
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary">Progresif Nominal</small>
                                <span class="fw-bold" id="progresifNominal{{ $f->id }}">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary">Total</small>
                                <span class="fw-bold text-success" id="totalDisplay{{ $f->id }}">
                                    {{ number_format(($f->type->pajak_normal ?? $f->pajak) + ($f->proses->adm1 ?? 0) + ($f->proses->jasa ?? 0) + ($f->proses->stck ?? 0),0,',','.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan STNK</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- MODAL STNK (EDIT) - TAMPIL JIKA SUDAH PUNYA STNK --}}
@if($f->stnk)
<div class="modal fade" id="editStnk{{ $f->stnk->id }}" tabindex="-1" aria-labelledby="editStnkLabel{{ $f->stnk->id }}" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form method="POST" action="{{ route('admin.management.stnk.update', $f->stnk->id) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header" style="background: var(--warning); border-bottom: none;">
                    <h5 class="modal-title text-white" id="editStnkLabel{{ $f->stnk->id }}">
                        <i class="bi bi-pencil-square me-2"></i>Edit STNK
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-2">
                        <div class="col-12 col-md-6 mb-2">
                            <div class="bg-light p-2 rounded">
                                <small class="text-secondary d-block">Nama Pemilik</small>
                                <span class="fw-semibold">{{ $f->nama_pemilik }}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="bg-light p-2 rounded">
                                <small class="text-secondary d-block">Pajak Awal</small>
                                <span class="fw-semibold">Rp {{ number_format($f->type->pajak_normal ?? $f->pajak,0,',','.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label">No Polisi</label>
                            <input type="text" name="no_polisi" class="form-control form-control-sm"
                                   value="{{ $f->stnk->no_polisi }}" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Progresif Ke</label>
                            <select name="progresif_ke" id="editProgresifKe{{ $f->stnk->id }}" class="form-select form-select-sm" required>
                                @for($i=1; $i<=5; $i++)
                                <option value="{{ $i }}" {{ $f->stnk->progresif_ke == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i==1 ? '(Normal)' : '' }}
                                </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Pajak</label>
                            <input type="number" name="pajak" id="editPajakInput{{ $f->stnk->id }}"
                                   class="form-control form-control-sm"
                                   value="{{ $f->stnk->pajak }}"
                                   required>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-md-3">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="tahun" class="form-control form-control-sm"
                                value="{{ $f->stnk->tahun }}" min="2000" max="2050" placeholder="YYYY">
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label">Tahun ACC</label>
                            <input type="number" name="tahun_acc" class="form-control form-control-sm"
                                value="{{ $f->stnk->tahun_acc }}" min="2000" max="2050" placeholder="YYYY">
                        </div>
                    </div>

                    @if($f->proses)
                    <div class="alert alert-warning border-0 py-2 mb-0">
                        <h6 class="mb-1 fw-semibold" style="font-size: 0.8rem;">
                            <i class="bi bi-exclamation-triangle me-2"></i>Perhitungan Ulang
                        </h6>
                        <small class="text-secondary d-block">
                            Total akan dihitung ulang: Pajak + ADM (Rp {{ number_format($f->proses->adm1 + $f->proses->jasa,0,',','.') }}) + STCK (Rp {{ number_format($f->proses->stck,0,',','.') }})
                        </small>
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-warning">Update STNK</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- MODAL BPKB (CREATE) - TAMPIL JIKA SUDAH STNK DAN BELUM BPKB --}}
@if($f->stnk && !$f->stnk->bpkb)
<div class="modal fade" id="modalBpkb{{ $f->stnk->id }}" tabindex="-1" aria-labelledby="modalBpkbLabel{{ $f->stnk->id }}" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form method="POST" action="{{ route('admin.management.bpkb.store',$f->stnk->id) }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header" style="background: var(--success); border-bottom: none;">
                    <h5 class="modal-title text-white" id="modalBpkbLabel{{ $f->stnk->id }}">
                        <i class="bi bi-file-earmark-plus me-2"></i>Input BPKB
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Nama Pemilik</small>
                            <span class="fw-semibold">{{ $f->nama_pemilik }}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">No Polisi</small>
                            <span class="fw-semibold">{{ $f->stnk->no_polisi }}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">No Mesin</small>
                            <span class="fw-semibold">{{ $f->no_mesin }}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">No BPKB *</label>
                        <input type="text" name="no_bpkb" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success">Simpan BPKB</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- MODAL BPKB (EDIT) - TAMPIL JIKA SUDAH PUNYA BPKB --}}
@if($f->stnk && $f->stnk->bpkb)
<div class="modal fade" id="editBpkb{{ $f->stnk->bpkb->id }}" tabindex="-1" aria-labelledby="editBpkbLabel{{ $f->stnk->bpkb->id }}" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <form method="POST" action="{{ route('admin.management.bpkb.update', $f->stnk->bpkb->id) }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header" style="background: #7c3aed; border-bottom: none;">
                    <h5 class="modal-title text-white" id="editBpkbLabel{{ $f->stnk->bpkb->id }}">
                        <i class="bi bi-file-earmark-text me-2"></i>Edit BPKB
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">Nama Pemilik</small>
                            <span class="fw-semibold">{{ $f->nama_pemilik }}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">No Polisi</small>
                            <span class="fw-semibold">{{ $f->stnk->no_polisi }}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="bg-light p-2 rounded">
                            <small class="text-secondary d-block">No Mesin</small>
                            <span class="fw-semibold">{{ $f->no_mesin }}</span>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">No BPKB</label>
                        <input type="text" name="no_bpkb" class="form-control form-control-sm"
                               value="{{ $f->stnk->bpkb->no_bpkb }}" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" style="background: #7c3aed; border-color: #7c3aed; color: white;">Update BPKB</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endforeach

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // ==========================================
    // INISIALISASI SELECT2
    // ==========================================
    function initSelect2(element, options = {}) {
        const defaultOptions = {
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: "Pilih...",
            allowClear: true,
            minimumResultsForSearch: 5,
            dropdownCssClass: 'select2-small',
            selectionCssClass: 'select2-small'
        };

        const mergedOptions = {...defaultOptions, ...options};
        $(element).select2(mergedOptions);
    }

    // Inisialisasi semua Select2 filter
    $('.select2-filter').each(function() {
        initSelect2(this);
    });

    // Inisialisasi Select2 untuk modal dengan event delegation
    $(document).on('shown.bs.modal', function(e) {
        $(e.target).find('.select2-modal').each(function() {
            if (!$(this).hasClass('select2-hidden-accessible')) {
                const modalId = $(e.target).attr('id');
                initSelect2(this, {
                    dropdownParent: $(`#${modalId}`)
                });
            }
        });
    });

    // ==========================================
    // FILTER WILAYAH BERANAK - DYNAMIC DEPENDENT
    // ==========================================
    function loadWilayahBeranakForFilter(wilayahId, callback) {
        const $wilayahBeranakFilter = $('#wilayahBeranakFilter');

        if (!wilayahId) {
            $wilayahBeranakFilter.html('<option value="">Semua Wilayah Beranak</option>');
            $wilayahBeranakFilter.prop('disabled', true);
            $('#wilayahBeranakFilter').closest('.col-md-2').find('small.text-muted').remove();
            if (callback) callback();
            return;
        }

        $wilayahBeranakFilter.prop('disabled', true);
        $wilayahBeranakFilter.html('<option value="">Loading...</option>');

        $.ajax({
            url: '{{ route("admin.management.getWilayahBeranakFilter") }}',
            type: 'GET',
            data: { wilayah_id: wilayahId },
            success: function(response) {
                $wilayahBeranakFilter.html('<option value="">Semua Wilayah Beranak</option>');

                if (response.wilayahBeranaks && response.wilayahBeranaks.length > 0) {
                    $.each(response.wilayahBeranaks, function(index, item) {
                        $wilayahBeranakFilter.append(
                            $('<option>', {
                                value: item.id,
                                text: item.nama
                            })
                        );
                    });
                    $wilayahBeranakFilter.prop('disabled', false);
                } else {
                    $wilayahBeranakFilter.html('<option value="">Tidak ada wilayah beranak</option>');
                    $wilayahBeranakFilter.prop('disabled', true);
                    $('#wilayahBeranakFilter').closest('.col-md-2').append(
                        '<small class="text-secondary d-block mt-1" style="font-size: 0.65rem;">' +
                        '<i class="bi bi-exclamation-circle"></i> Wilayah ini tidak memiliki wilayah beranak' +
                        '</small>'
                    );
                }

                if (callback) callback();
            },
            error: function() {
                $wilayahBeranakFilter.html('<option value="">Error loading data</option>');
                $wilayahBeranakFilter.prop('disabled', true);
                if (callback) callback();
            }
        });
    }

    // Event handler untuk wilayah filter
    $('#wilayahFilter').on('change', function() {
        const wilayahId = $(this).val();
        loadWilayahBeranakForFilter(wilayahId, function() {
            setTimeout(function() {
                autoFilter();
                $('#filterForm').submit();
            }, 300);
        });
    });

    // ==========================================
    // LOGIC FILTER FORM
    // ==========================================
    function submitFilterForm() {
        autoFilter();
        $('#filterForm').submit();
    }

    $('#typeFilter, #statusFilter, #dealerFilter').on('change', function() {
        submitFilterForm();
    });

    $('#dateFrom, #dateTo').on('change', function() {
        submitFilterForm();
    });

    $('#searchInput').on('keyup', function(e) {
        if (e.key === 'Enter') {
            submitFilterForm();
        } else {
            autoFilter();
        }
    });

    // ==========================================
    // LOGIC MODAL TAMBAH FAKTUR
    // ==========================================
    $('#modalFaktur').on('hidden.bs.modal', function() {
        $('#dealerSelect').val(null).trigger('change');
        $('#typeSelect').html('<option value="">-- Pilih Dealer Dulu --</option>').prop('disabled', true);
        $('#wilayahSelect').html('<option value="">-- Pilih Dealer Dulu --</option>').prop('disabled', true);
        $('#wilayahBeranakSelect').html('<option value="">-- Pilih Wilayah Dulu --</option>').prop('disabled', true);
        $('#pajakPreview, #admPreview, #jasaPreview, #stckPreview, #totalPreview').val('');
    });

    function formatRupiah(angka) {
        if (isNaN(angka) || angka === null || angka === undefined) {
            angka = 0;
        }
        return new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(angka);
    }

    function updateTotalPreview(pajak, adm, jasa, stck) {
        const total = pajak + adm + jasa + stck;
        $('#pajakPreview').val(formatRupiah(pajak));
        $('#admPreview').val(formatRupiah(adm));
        $('#jasaPreview').val(formatRupiah(jasa));
        $('#stckPreview').val(formatRupiah(stck));
        $('#totalPreview').val(formatRupiah(total));
    }

    $('#dealerSelect').on('change', function() {
        const dealerId = $(this).val();

        if (!dealerId) {
            $('#typeSelect').html('<option value="">-- Pilih Dealer Dulu --</option>').prop('disabled', true);
            $('#wilayahSelect').html('<option value="">-- Pilih Dealer Dulu --</option>').prop('disabled', true);
            $('#wilayahBeranakSelect').html('<option value="">-- Pilih Wilayah Dulu --</option>').prop('disabled', true);
            updateTotalPreview(0, 0, 0, 0);
            return;
        }

        $('#typeSelect, #wilayahSelect').html('<option value="">Loading...</option>').prop('disabled', true);
        $('#wilayahBeranakSelect').html('<option value="">-- Pilih Wilayah Dulu --</option>').prop('disabled', true);

        $.ajax({
            url: '{{ route("admin.management.getFormData") }}',
            type: 'GET',
            data: { dealer_id: dealerId },
            success: function(response) {
                // Type options
                let typeOptions = '<option value="">-- Pilih Type --</option>';
                $.each(response.types, function(index, type) {
                    typeOptions += `<option value="${type.id}" data-pajak="${type.pajak_normal}">${type.nama_type}</option>`;
                });
                $('#typeSelect').html(typeOptions).prop('disabled', false);

                // Wilayah options
                let wilayahOptions = '<option value="">-- Pilih Wilayah --</option>';
                $.each(response.wilayahs, function(index, wilayah) {
                    wilayahOptions += `<option value="${wilayah.id}"
                        data-adm="${wilayah.adm}"
                        data-jasa="${wilayah.jasa}"
                        data-stck="${wilayah.stck}">
                        ${wilayah.nama}
                    </option>`;
                });
                $('#wilayahSelect').html(wilayahOptions).prop('disabled', false);

                // Reinit select2
                initSelect2('#typeSelect', { dropdownParent: $('#modalFaktur') });
                initSelect2('#wilayahSelect', { dropdownParent: $('#modalFaktur') });

                updateTotalPreview(0, 0, 0, 0);
            },
            error: function() {
                $('#typeSelect').html('<option value="">Error loading data</option>');
                $('#wilayahSelect').html('<option value="">Error loading data</option>');
            }
        });
    });

    $('#typeSelect').on('change', function() {
        const selected = $(this).find('option:selected');
        const pajak = parseInt(selected.data('pajak')) || 0;
        const adm = parseInt($('#wilayahSelect').find('option:selected').data('adm')) || 0;
        const jasa = parseInt($('#wilayahSelect').find('option:selected').data('jasa')) || 0;
        const stck = parseInt($('#wilayahSelect').find('option:selected').data('stck')) || 0;
        updateTotalPreview(pajak, adm, jasa, stck);
    });

    $('#wilayahSelect').on('change', function() {
        const selected = $(this).find('option:selected');
        const wilayahId = $(this).val();
        const dealerId = $('#dealerSelect').val();

        const adm = parseInt(selected.data('adm')) || 0;
        const jasa = parseInt(selected.data('jasa')) || 0;
        const stck = parseInt(selected.data('stck')) || 0;
        const pajak = parseInt($('#typeSelect').find('option:selected').data('pajak')) || 0;
        updateTotalPreview(pajak, adm, jasa, stck);

        if (!wilayahId) {
            $('#wilayahBeranakSelect').html('<option value="">-- Pilih Wilayah Dulu --</option>').prop('disabled', true);
            return;
        }

        $.ajax({
            url: '{{ route("admin.management.getFormData") }}',
            type: 'GET',
            data: { dealer_id: dealerId, wilayah_id: wilayahId },
            success: function(response) {
                let wilayahBeranakOptions = '<option value="">-- Pilih Wilayah Beranak --</option>';

                if (response.wilayahBeranaks && response.wilayahBeranaks.length > 0) {
                    $.each(response.wilayahBeranaks, function(index, wilayahBeranak) {
                        wilayahBeranakOptions += `<option value="${wilayahBeranak.id}">${wilayahBeranak.nama}</option>`;
                    });
                    $('#wilayahBeranakSelect').html(wilayahBeranakOptions).prop('disabled', false);
                } else {
                    $('#wilayahBeranakSelect').html('<option value="">Tidak ada wilayah beranak</option>').prop('disabled', true);
                }

                initSelect2('#wilayahBeranakSelect', { dropdownParent: $('#modalFaktur') });
            },
            error: function() {
                $('#wilayahBeranakSelect').html('<option value="">Error loading data</option>').prop('disabled', true);
            }
        });
    });

    // ==========================================
    // LOGIC MODAL EDIT FAKTUR
    // ==========================================
    function updateEditPreview(fakturId) {
        const typeSelect = $('#editTypeSelect' + fakturId);
        const wilayahSelect = $('#editWilayahSelect' + fakturId);

        if (!typeSelect.length || !wilayahSelect.length) return;

        const pajak = parseInt(typeSelect.find('option:selected').data('pajak')) || 0;
        const adm = parseInt(wilayahSelect.find('option:selected').data('adm')) || 0;
        const jasa = parseInt(wilayahSelect.find('option:selected').data('jasa')) || 0;
        const stck = parseInt(wilayahSelect.find('option:selected').data('stck')) || 0;
        const total = pajak + adm + jasa + stck;

        $('#editPajakPreview' + fakturId).val(formatRupiah(pajak));
        $('#editAdmPreview' + fakturId).val(formatRupiah(adm));
        $('#editJasaPreview' + fakturId).val(formatRupiah(jasa));
        $('#editStckPreview' + fakturId).val(formatRupiah(stck));
        $('#editTotalPreview' + fakturId).val(formatRupiah(total));
    }

    $(document).on('change', '.select2-modal', function() {
        const id = $(this).attr('id');
        if (id && (id.includes('editTypeSelect') || id.includes('editWilayahSelect'))) {
            const fakturId = id.replace('editTypeSelect', '').replace('editWilayahSelect', '');
            updateEditPreview(fakturId);
        }
    });

    $(document).on('shown.bs.modal', function(e) {
        const modal = $(e.target);
        if (modal.attr('id') && modal.attr('id').startsWith('editFaktur')) {
            const fakturId = modal.attr('id').replace('editFaktur', '');
            setTimeout(function() {
                updateEditPreview(fakturId);
            }, 100);
        }
    });

    // ==========================================
    // PROGRESIF LOGIC UNTUK MODAL STNK
    // ==========================================
    function setupProgresifLogic(fakturId, pajakAwalValue, admValue, stckValue) {
        const progresifKe = document.getElementById('progresifKe' + fakturId);
        const pajakInput = document.getElementById('pajakInput' + fakturId);
        const progresifNominal = document.getElementById('progresifNominal' + fakturId);
        const pajakDisplay = document.getElementById('pajakDisplay' + fakturId);
        const totalDisplay = document.getElementById('totalDisplay' + fakturId);
        const pajakHelper = document.getElementById('pajakHelper' + fakturId);

        if (!progresifKe || !pajakInput) return;

        function togglePajakInput(isEditable) {
            if (isEditable) {
                pajakInput.readOnly = false;
                pajakInput.classList.remove('bg-light');
                pajakInput.classList.add('bg-white');
                pajakHelper.textContent = 'Masukkan pajak progresif manual';
                pajakHelper.className = 'text-primary';
            } else {
                pajakInput.readOnly = true;
                pajakInput.value = pajakAwalValue;
                pajakInput.classList.remove('bg-white');
                pajakInput.classList.add('bg-light');
                pajakHelper.textContent = 'Otomatis menggunakan pajak awal';
                pajakHelper.className = 'text-muted';
            }
        }

        function calculateProgresif() {
            const progresifKeValue = parseInt(progresifKe.value);
            let pajakInputValue = parseFloat(pajakInput.value);

            if (isNaN(pajakInputValue) || pajakInputValue < pajakAwalValue) {
                pajakInputValue = pajakAwalValue;
            }

            if (progresifKeValue === 1) {
                togglePajakInput(false);
                pajakInput.value = pajakAwalValue;
                progresifNominal.textContent = 'Rp 0';
            } else {
                togglePajakInput(true);

                if (pajakInputValue === pajakAwalValue) {
                    const defaultProgresif = pajakAwalValue;
                    pajakInput.value = defaultProgresif;
                    const nominal = defaultProgresif - pajakAwalValue;
                    progresifNominal.textContent = 'Rp ' + formatRupiah(nominal);
                } else {
                    const nominal = pajakInputValue - pajakAwalValue;
                    progresifNominal.textContent = 'Rp ' + formatRupiah(nominal);
                }
            }

            pajakDisplay.textContent = formatRupiah(pajakInputValue);
            const total = pajakInputValue + admValue + stckValue;
            totalDisplay.textContent = formatRupiah(total);
        }

        progresifKe.addEventListener('change', calculateProgresif);
        pajakInput.addEventListener('input', calculateProgresif);
        pajakInput.addEventListener('blur', function() {
            let value = parseFloat(this.value);
            if (isNaN(value) || value < pajakAwalValue) {
                this.value = pajakAwalValue;
                calculateProgresif();
            }
        });

        togglePajakInput(false);
        calculateProgresif();
    }

    // ==========================================
    // DELETE MULTIPLE LOGIC
    // ==========================================
    let selectedIds = [];

    $('#selectAll').change(function() {
        const isChecked = $(this).is(':checked');
        $('.row-checkbox').prop('checked', isChecked);
        updateSelectedCount();
    });

    $(document).on('change', '.row-checkbox', function() {
        updateSelectedCount();
        const total = $('.row-checkbox').length;
        const checked = $('.row-checkbox:checked').length;
        $('#selectAll').prop('checked', total === checked);
    });

    function updateSelectedCount() {
        selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });
        const count = selectedIds.length;
        $('#selectedCount').text(count);
        $('#deleteCount').text(count);
        $('#btnDeleteMultiple').prop('disabled', count === 0);
    }

    $('#confirmDeleteMultiple').click(function() {
        const $btn = $(this);
        const originalText = $btn.html();

        if (selectedIds.length === 0) {
            alert('Tidak ada data yang dipilih');
            return;
        }

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Menghapus...');

        $.ajax({
            url: '{{ route("admin.management.delete-multiple") }}',
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}',
                ids: selectedIds
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteMultipleModal').modal('hide');
                    showAlert('success', response.message);
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('danger', response.message);
                    $btn.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat menghapus';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                showAlert('danger', message);
                $btn.prop('disabled', false).html(originalText);
            }
        });
    });

    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} border-0 mb-3 alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} me-2"></i>
                    <span>${message}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        $('.container-fluid').prepend(alertHtml);
        setTimeout(function() {
            $('.alert-dismissible').alert('close');
        }, 5000);
    }

    // ==========================================
    // SUMMARY DATA DAN AUTO FILTER
    // ==========================================
    function loadSummaryData() {
        const params = {
            dealer_id: $('#dealerFilter').val(),
            type_id: $('#typeFilter').val(),
            wilayah_id: $('#wilayahFilter').val(),
            wilayah_beranak_id: $('#wilayahBeranakFilter').val(),
            status: $('#statusFilter').val(),
            tanggal_dari: $('#dateFrom').val(),
            tanggal_sampai: $('#dateTo').val()
        };

        $('#summaryLoading').show();
        $('#summaryContent').hide();

        $.ajax({
            url: '{{ route("admin.management.summary") }}',
            type: 'GET',
            data: params,
            success: function(response) {
                $('#totalPajak').text('Rp ' + formatRupiah(response.total_pajak));
                $('#totalAdm').text('Rp ' + formatRupiah(response.total_adm));
                $('#totalJasa').text('Rp ' + formatRupiah(response.total_jasa));
                $('#totalStck').text('Rp ' + formatRupiah(response.total_stck));
                $('#totalTransaksi').text(response.total_transaksi);
                $('#totalKeseluruhan').text('Rp ' + formatRupiah(response.total_keseluruhan));
                $('#summaryLoading').hide();
                $('#summaryContent').fadeIn();
            },
            error: function() {
                $('#summaryLoading').hide();
                $('#summaryContent').hide();
            }
        });
    }

    let filterTimeout;
    function autoFilter() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(function() {
            loadSummaryData();
        }, 500);
    }

    // Initial load
    loadSummaryData();

    // ==========================================
    // INIT PROGRESIF LOGIC FOR STNK MODALS
    // ==========================================
    $(document).on('shown.bs.modal', function(e) {
        const modal = $(e.target);
        if (modal.attr('id') && modal.attr('id').startsWith('modalStnk')) {
            const fakturId = modal.attr('id').replace('modalStnk', '');
            setTimeout(function() {
                @foreach($fakturs as $f)
                    @if($f->proses && !$f->stnk)
                        if ({{ $f->id }} == fakturId) {
                            setupProgresifLogic(
                                {{ $f->id }},
                                parseFloat({{ $f->type->pajak_normal ?? $f->pajak }}),
                                parseFloat({{ $f->proses->adm1 ?? 0 }}) + parseFloat({{ $f->proses->jasa ?? 0 }}),
                                parseFloat({{ $f->proses->stck ?? 0 }})
                            );
                        }
                    @endif
                @endforeach
            }, 200);
        }
    });

    // ==========================================
    // FOCUS MANAGEMENT UNTUK MODAL
    // ==========================================
    $(document).on('shown.bs.modal', function() {
        $(this).find('input:visible:first').focus();
    });

    // Prevent modal from closing when clicking outside
    $('.modal').on('click', function(e) {
        if ($(e.target).hasClass('modal')) {
            return false;
        }
    });

    // ==========================================
    // INITIAL STATE CHECK
    // ==========================================
    if (!$('#wilayahFilter').val()) {
        $('#wilayahBeranakFilter').prop('disabled', true);
        $('#wilayahBeranakFilter').html('<option value="">Semua Wilayah Beranak</option>');
    }
});
</script>
@endpush
