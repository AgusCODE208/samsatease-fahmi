@extends('layouts.app')

@section('title', 'Export Rekap Keuangan')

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

    .badge.bg-success { background-color: var(--success) !important; }
    .badge.bg-info { background-color: var(--info) !important; }
    .badge.bg-warning { background-color: var(--warning) !important; }
    .badge.bg-danger { background-color: var(--danger) !important; }
    .badge.bg-secondary { background-color: var(--secondary) !important; }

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

    .card:hover {
        transform: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05) !important;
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

    /* MODAL STYLING */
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
       WARNA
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

    .bg-primary { background-color: var(--primary-color) !important; }
    .bg-success { background-color: var(--success) !important; }
    .bg-danger { background-color: var(--danger) !important; }
    .bg-warning { background-color: var(--warning) !important; }
    .bg-info { background-color: var(--info) !important; }
    .bg-light { background-color: var(--light) !important; }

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

    /* ==========================================
       BACKGROUND OPACITY
       ========================================== */
    .bg-primary.bg-opacity-10 { background-color: rgba(10, 92, 140, 0.1) !important; }
    .bg-success.bg-opacity-10 { background-color: rgba(14, 124, 74, 0.1) !important; }
    .bg-warning.bg-opacity-10 { background-color: rgba(154, 92, 14, 0.1) !important; }
    .bg-info.bg-opacity-10 { background-color: rgba(10, 106, 116, 0.1) !important; }
    .bg-danger.bg-opacity-10 { background-color: rgba(161, 43, 43, 0.1) !important; }
    .bg-secondary.bg-opacity-10 { background-color: rgba(75, 85, 99, 0.1) !important; }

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
       STICKY HEADER & FOOTER
       ========================================== */
    .sticky-header thead th {
        position: sticky;
        top: 0;
        background: white;
        z-index: 5;
        border-bottom: 1px solid #dee2e6;
    }

    .sticky-footer {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 5;
        border-top: 1px solid #dee2e6;
    }

    /* ==========================================
       STCK GROUPING TABLE
       ========================================== */
    .table-bordered th[colspan="2"] {
        background-color: #f3f4f6 !important;
        color: var(--dark);
        font-weight: 600;
        border-left: 1px solid #dee2e6;
    }

    /* ==========================================
       RESPONSIVE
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

        .d-flex.gap-2 {
            gap: 0.25rem !important;
        }

        .table-bordered {
            min-width: 1000px;
        }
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

    .modal { z-index: 1060 !important; }
    .modal-backdrop { z-index: 1050 !important; }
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
                Export Rekap Keuangan
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Export Rekap</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- QUICK STATS --}}
    <div class="row mb-3 g-1">
        <div class="col-6 col-md-3">
            <div class="summary-item">
                <i class="bi bi-card-checklist text-primary"></i>
                <div class="fw-bold">{{ $data->total() }}</div>
                <small>Total Faktur</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="summary-item">
                <i class="bi bi-receipt text-success"></i>
                <div class="fw-bold">{{ $rekapGroups ? $rekapGroups->count() : 0 }}</div>
                <small>Total Rekap</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="summary-item">
                <i class="bi bi-file-excel text-warning"></i>
                <div class="fw-bold">{{ $belumExportCount ?? 0 }}</div>
                <small>Belum Export</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="summary-item">
                <i class="bi bi-printer text-info"></i>
                <div class="fw-bold">{{ $belumPrintCount ?? 0 }}</div>
                <small>Belum Print</small>
            </div>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card border-0 mb-3">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('admin.export.rekap') }}" id="filterForm">
                <div class="row g-1 align-items-end">
                    {{-- SEARCH --}}
                    <div class="col-12 col-md-3">
                        <label class="form-label mb-0">Cari (No Polisi / Nama)</label>
                        <input type="text"
                               name="search"
                               id="searchInput"
                               class="form-control form-control-sm"
                               placeholder="CT 1234 AB..."
                               value="{{ request('search') }}">
                    </div>

                    {{-- TANGGAL MULAI --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">Tanggal Mulai</label>
                        <input type="date"
                               name="start_date"
                               id="startDateFilter"
                               class="form-control form-control-sm"
                               value="{{ request('start_date') }}">
                    </div>

                    {{-- TANGGAL SELESAI --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">Tanggal Selesai</label>
                        <input type="date"
                               name="end_date"
                               id="endDateFilter"
                               class="form-control form-control-sm"
                               value="{{ request('end_date') }}">
                    </div>

                    {{-- FILTER KATEGORI --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">Kategori</label>
                        <select name="kategori_id" id="kategoriFilter" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER WILAYAH --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">Wilayah</label>
                        <select name="wilayah_id" id="wilayahFilter" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @foreach($wilayahs as $wilayah)
                            <option value="{{ $wilayah->id }}" {{ request('wilayah_id') == $wilayah->id ? 'selected' : '' }}>
                                {{ $wilayah->nama_wilayah }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER WILAYAH BERANAK --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">Wilayah²</label>
                        <select name="wilayah_beranak_id"
                                id="wilayahBeranakFilter"
                                class="form-select form-select-sm"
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

                    {{-- FILTER STATUS --}}
                    <div class="col-12 col-md-2">
                        <label class="form-label mb-0">Status</label>
                        <select name="status" id="statusFilter" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="belum_export" {{ request('status') == 'belum_export' ? 'selected' : '' }}>Belum Export</option>
                            <option value="sudah_export" {{ request('status') == 'sudah_export' ? 'selected' : '' }}>Sudah Export</option>
                            <option value="belum_print" {{ request('status') == 'belum_print' ? 'selected' : '' }}>Belum Print</option>
                            <option value="sudah_print" {{ request('status') == 'sudah_print' ? 'selected' : '' }}>Sudah Print</option>
                        </select>
                    </div>

                    {{-- TOMBOL ACTION --}}
                    <div class="col-12 col-md-2">
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            @if(request()->hasAny(['search', 'start_date', 'end_date', 'kategori_id', 'wilayah_id', 'wilayah_beranak_id', 'status']))
                            <a href="{{ route('admin.export.rekap') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-x-circle"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if(request()->hasAny(['search', 'start_date', 'end_date', 'kategori_id', 'wilayah_id', 'wilayah_beranak_id', 'status']))
                <div class="mt-1">
                    <small class="text-secondary">
                        <i class="bi bi-funnel"></i> Filter aktif
                        @if(request('search')) · "{{ request('search') }}" @endif
                        @if(request('start_date') && request('end_date')) · {{ date('d/m/Y', strtotime(request('start_date'))) }} - {{ date('d/m/Y', strtotime(request('end_date'))) }} @endif
                        @if(request('kategori_id')) · {{ $kategoris->find(request('kategori_id'))->nama_kategori ?? '' }} @endif
                        @if(request('wilayah_id')) · {{ $wilayahs->find(request('wilayah_id'))->nama_wilayah ?? '' }} @endif
                        @if(request('wilayah_beranak_id')) · {{ $wilayahBeranaksForFilter->find(request('wilayah_beranak_id'))->nama_wilayah_beranak ?? '' }} @endif
                        @if(request('status')) · {{ $statusLabels[request('status')] ?? request('status') }} @endif
                    </small>
                </div>
                @endif
            </form>
        </div>
    </div>

    {{-- EXPORT SETTINGS & DATA --}}
    <div class="row g-3">
        {{-- KOLOM KIRI: SETTINGS --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 h-100">
                <div class="card-header">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-gear me-2"></i>Pengaturan Export
                    </h5>
                </div>
                <div class="card-body p-2">
                    {{-- SUMMARY SELECTED DATA --}}
                    <div class="alert alert-warning border-0 p-2 mb-2" id="selectedSummary" style="display: none;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-info-circle"></i>
                            <div style="font-size: 0.8rem;">
                                <span id="selectedCountText">0</span> Faktur ·
                                <span id="selectedRekapCountText">0</span> Rekap
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.export.excel') }}" id="exportForm">
                        @csrf
                        <input type="hidden" name="selected_ids" id="selectedIdsInput" value="">
                        <input type="hidden" name="selected_rekap_ids" id="selectedRekapIdsInput" value="">

                        {{-- Hidden filter values --}}
                        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                        @if(request('start_date')) <input type="hidden" name="start_date" value="{{ request('start_date') }}"> @endif
                        @if(request('end_date')) <input type="hidden" name="end_date" value="{{ request('end_date') }}"> @endif
                        @if(request('kategori_id')) <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}"> @endif
                        @if(request('wilayah_id')) <input type="hidden" name="wilayah_id" value="{{ request('wilayah_id') }}"> @endif
                        @if(request('wilayah_beranak_id')) <input type="hidden" name="wilayah_beranak_id" value="{{ request('wilayah_beranak_id') }}"> @endif
                        @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif

                        {{-- PILIHAN TABEL --}}
                        <div class="mb-2">
                            <label class="form-label">Pilih Tabel</label>
                            <div class="d-flex gap-2">
                                <div class="form-check">
                                    <input class="form-check-input tabel-faktur-checkbox"
                                           type="checkbox"
                                           name="export_tables[]"
                                           value="faktur"
                                           id="exportTableFaktur"
                                           checked>
                                    <label class="form-check-label" for="exportTableFaktur" style="font-size: 0.85rem;">
                                        Faktur
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input tabel-ringkasan-checkbox"
                                           type="checkbox"
                                           name="export_tables[]"
                                           value="ringkasan"
                                           id="exportTableRingkasan"
                                           checked>
                                    <label class="form-check-label" for="exportTableRingkasan" style="font-size: 0.85rem;">
                                        Ringkasan
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM TABEL FAKTUR --}}
                        <div class="mb-2" id="fakturColumnsSection">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0">Kolom Tabel Faktur</label>
                                <div>
                                    <button type="button" class="btn btn-xs btn-outline-primary" onclick="selectAllFakturColumns()">Semua</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="deselectAllFakturColumns()">Batal</button>
                                </div>
                            </div>
                            <div class="row g-1">
                                @php
                                    $fakturColumns = [
                                        'no' => 'No',
                                        'nama' => 'Nama Pemilik',
                                        'dealer' => 'Dealer',
                                        'tahun' => 'Tahun',
                                        'no_polisi' => 'No Polisi',
                                        'type' => 'Type',
                                        'pajak' => 'Pajak',
                                        'adm' => 'Adm',
                                        'tahun_acc' => 'Tahun ACC',
                                        'wilayah' => 'Wilayah',
                                        'wilayah_beranak' => 'Wilayah²',
                                    ];
                                @endphp
                                @foreach($fakturColumns as $key => $label)
                                <div class="col-6 mb-1">
                                    <div class="form-check">
                                        <input class="form-check-input faktur-column-checkbox"
                                               type="checkbox"
                                               name="faktur_columns[]"
                                               value="{{ $key }}"
                                               id="fakturCol_{{ $key }}"
                                               checked>
                                        <label class="form-check-label" for="fakturCol_{{ $key }}" style="font-size: 0.8rem;">
                                            {{ $label }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- KOLOM TABEL RINGKASAN --}}
                        <div class="mb-2" id="ringkasanColumnsSection">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0">Kolom Tabel Ringkasan</label>
                                <div>
                                    <button type="button" class="btn btn-xs btn-outline-success" onclick="selectAllRingkasanColumns()">Semua</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="deselectAllRingkasanColumns()">Batal</button>
                                </div>
                            </div>
                            <div class="row g-1">
                                @php
                                    $ringkasanColumns = [
                                        'no' => 'No',
                                        'tanggal' => 'Tanggal',
                                        'transfer' => 'Transfer',
                                        'sisa_lama' => 'Sisa Lama',
                                        'total_faktur' => 'Total Faktur',
                                        'stck_manual_qty' => 'STCK Manual Qty',
                                        'stck_manual_nominal' => 'STCK Manual Nominal',
                                        'stck_cetak_qty' => 'STCK Cetak Qty',
                                        'stck_cetak_nominal' => 'STCK Cetak Nominal',
                                        'mutasi' => 'Mutasi',
                                        'total_wajib' => 'Total Wajib',
                                        'total_masuk' => 'Total Masuk',
                                        'sisa_uang' => 'Sisa Uang',
                                        'sisa_kurang' => 'Kurang',
                                    ];
                                @endphp
                                @foreach($ringkasanColumns as $key => $label)
                                <div class="col-6 mb-1">
                                    <div class="form-check">
                                        <input class="form-check-input ringkasan-column-checkbox"
                                               type="checkbox"
                                               name="ringkasan_columns[]"
                                               value="{{ $key }}"
                                               id="ringkasanCol_{{ $key }}"
                                               data-group="{{ str_contains($key, 'stck_manual') ? 'manual' : (str_contains($key, 'stck_cetak') ? 'cetak' : 'other') }}"
                                               checked>
                                        <label class="form-check-label" for="ringkasanCol_{{ $key }}" style="font-size: 0.8rem;">
                                            {{ $label }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- JUDUL FILE --}}
                        <div class="mb-2">
                            <label class="form-label">Judul File</label>
                            <input type="text"
                                   name="title"
                                   id="fileTitle"
                                   value="DATA TERIMA FAKTUR {{ date('F Y') }}"
                                   class="form-control form-control-sm"
                                   placeholder="Contoh: Rekap Keuangan Januari 2025">
                        </div>

                        {{-- TOMBOL ACTION --}}
                        <div class="mt-3">
                            <div class="d-grid gap-1">
                                <button type="button"
                                        onclick="startExportProcess()"
                                        id="exportBtn"
                                        class="btn btn-sm btn-success"
                                        disabled>
                                    <i class="bi bi-file-excel"></i> Export Excel
                                </button>
                                <button type="button"
                                        onclick="startPrintProcess()"
                                        id="printBtn"
                                        class="btn btn-sm btn-primary"
                                        disabled>
                                    <i class="bi bi-printer"></i> Print
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- INFO PANEL --}}
                    <div class="alert alert-info border-0 p-2 mt-2 mb-0" style="font-size: 0.8rem;">
                        <div class="d-flex gap-2">
                            <i class="bi bi-info-circle"></i>
                            <div>
                                <span class="fw-semibold">Tips:</span>
                                <ul class="mb-0 ps-3">
                                    <li>Pilih data di tabel sebelah kanan</li>
                                    <li>Button akan aktif jika data dipilih</li>
                                    <li>Filter aktif akan mempengaruhi hasil export</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: DATA --}}
        <div class="col-12 col-lg-8">
            {{-- TABLE 1: DATA FAKTUR --}}
            <div class="card border-0 mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-card-checklist me-2"></i>Data Faktur
                        </h5>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="selectAllFaktur()">
                                <i class="bi bi-check-all"></i> Pilih Semua
                            </button>
                            <span class="text-secondary">Total: {{ $data->total() }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-2">
                    @if($data->isEmpty())
                    <div class="text-center py-3">
                        <i class="bi bi-inbox fs-2 text-secondary"></i>
                        <p class="mt-2 mb-0">Tidak ada data</p>
                        @if(request()->hasAny(['search', 'start_date', 'end_date', 'kategori_id', 'wilayah_id', 'wilayah_beranak_id', 'status']))
                        <a href="{{ route('admin.export.rekap') }}" class="btn btn-sm btn-outline-secondary mt-2">Reset Filter</a>
                        @endif
                    </div>
                    @else
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0 sticky-header">
                            <thead>
                                <tr>
                                    <th style="width: 40px;" class="text-center">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   id="checkAllFaktur"
                                                   onclick="toggleSelectAllFaktur(this)">
                                        </div>
                                    </th>
                                    <th class="text-center" style="width: 40px;">NO</th>
                                    <th>NAMA</th>
                                    <th style="width: 50px;">DEALER</th>
                                    <th class="text-center">TAHUN</th>
                                    <th>NO POLISI</th>
                                    <th>TYPE</th>
                                    <th class="text-end">PAJAK</th>
                                    <th class="text-end">ADM</th>
                                    <th class="text-center">ACC TAHUN</th>
                                    <th>WILAYAH</th>
                                    <th>WILAYAH²</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $i => $faktur)
                                @php
                                    $isExported = $faktur->rekapKeuangan && $faktur->rekapKeuangan->exported_at;
                                    $isPrinted = $faktur->rekapKeuangan && $faktur->rekapKeuangan->printed_at;
                                    $proses = $faktur->proses;
                                    $adm2 = $proses ? $proses->adm2 : 0;
                                @endphp
                                <tr style="{{ $isExported ? 'background-color: #f3f4f6;' : ($isPrinted ? 'background-color: #f9fafb;' : '') }}">
                                    <td class="text-center">
                                        <div class="form-check">
                                            <input class="form-check-input faktur-checkbox"
                                                   type="checkbox"
                                                   value="{{ $faktur->id }}"
                                                   data-rekap-id="{{ $faktur->rekap_keuangan_id }}"
                                                   onchange="updateSelection()">
                                        </div>
                                    </td>
                                    <td class="text-center">{{ $data->firstItem() + $i }}</td>
                                    <td style="font-size: 0.85rem;">{{ $faktur->nama_pemilik ?? '-' }}</td>
                                    <td style="font-size: 0.85rem;">{{ $faktur->dealer->nama_singkat ?? $faktur->dealer->nama_dealer ?? '-' }}</td>
                                    <td class="text-center">{{ $faktur->stnk->tahun?? '-' }}</td>
                                    <td class="text-center">
                                        @if($faktur->stnk && $faktur->stnk->no_polisi)
                                        <span style="font-size: 0.85rem;">{{ $faktur->stnk->no_polisi }}</span>
                                        @else
                                        -
                                        @endif
                                    </td>
                                    <td style="font-size: 0.85rem;">{{ $faktur->type->nama_type ?? '-' }}</td>
                                    <td class="text-end">
                                        Rp {{ number_format($faktur->stnk->pajak ?? $faktur->pajak ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">Rp {{ number_format($faktur->adm2 ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $faktur->stnk->tahun_acc ?? '-' }}</td>
                                    <td style="font-size: 0.85rem;">{{ $faktur->wilayah->nama_wilayah ?? '-' }}</td>
                                    <td style="font-size: 0.85rem;">{{ $faktur->wilayahBeranak->nama_wilayah_beranak ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-2 pt-2 border-top">
                        <small class="text-secondary mb-2 mb-md-0">
                            Menampilkan {{ $data->firstItem() }}-{{ $data->lastItem() }} dari {{ $data->total() }} data
                        </small>
                        <div class="pagination-wrapper">
                            {{ $data->withQueryString()->links() }}
                        </div>
                    </div>

                    <div class="mt-2">
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary">Total Data: {{ $data->total() }}</small>
                            <small class="text-secondary">Terpilih: <span id="fakturSelectedCount">0</span></small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- TABLE 2: RINGKASAN KEUANGAN --}}
            <div class="card border-0">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-receipt me-2"></i>Ringkasan Keuangan
                        </h5>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-success me-1" onclick="selectAllRekap()">
                                <i class="bi bi-check-all"></i> Pilih Semua
                            </button>
                            <span class="text-secondary">Total: {{ $rekapGroups ? $rekapGroups->count() : 0 }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-2">
                    @if(!$rekapGroups || $rekapGroups->isEmpty())
                    <div class="text-center py-3">
                        <i class="bi bi-receipt fs-2 text-secondary"></i>
                        <p class="mt-2 mb-0">Belum ada data ringkasan</p>
                    </div>
                    @else
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-bordered align-middle text-center mb-0" style="font-size: 0.8rem;">
                            <thead class="sticky-header">
                                <tr>
                                    <th style="width: 40px;" rowspan="2">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                type="checkbox"
                                                id="checkAllRekap"
                                                onclick="toggleSelectAllRekap(this)">
                                        </div>
                                    </th>
                                    <th rowspan="2" style="width: 40px;">NO</th>
                                    <th rowspan="2">TANGGAL</th>
                                    <th rowspan="2">TRANSFER</th>
                                    <th rowspan="2">SISA LAMA</th>
                                    <th rowspan="2">TOTAL FAKTUR</th>
                                    <th colspan="2" style="border-left: 1px solid #dee2e6;">STCK MANUAL</th>
                                    <th colspan="2">STCK CETAK</th>
                                    <th rowspan="2">MUTASI</th>
                                    <th rowspan="2">TOTAL WAJIB</th>
                                    <th rowspan="2">TOTAL MASUK</th>
                                    <th rowspan="2">SALDO</th>
                                </tr>
                                <tr>
                                    <th style="width: 50px; border-left: 1px solid #dee2e6;">QTY</th>
                                    <th style="width: 90px;">NOMINAL</th>
                                    <th style="width: 50px;">QTY</th>
                                    <th style="width: 90px;">NOMINAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekapGroups as $rekapId => $items)
                                    @php
                                        $rk = $items->first()->rekapKeuangan;
                                        if(!$rk) continue;

                                        $stckManualQty = $rk->jumlahStcks ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'manual')->sum('qty') : 0;
                                        $stckManualNominal = $rk->jumlahStcks ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'manual')->sum('subtotal') : 0;
                                        $stckCetakQty = $rk->jumlahStcks ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'cetak')->sum('qty') : 0;
                                        $stckCetakNominal = $rk->jumlahStcks ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'cetak')->sum('subtotal') : 0;

                                        $totalStck = $stckManualNominal + $stckCetakNominal;
                                        $totalFaktur = $rk->total_faktur ?? 0;
                                        $mutasi = $rk->mutasi ?? 0;
                                        $totalWajib = $totalFaktur + $totalStck + $mutasi;
                                        $totalMasuk = ($rk->transfer ?? 0) + ($rk->sisa_lama ?? 0);
                                        $sisaUang = $rk->sisa_uang ?? 0;
                                        $sisaKurang = $rk->sisa_kurang ?? 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input rekap-checkbox"
                                                       type="checkbox"
                                                       value="{{ $rekapId }}"
                                                       data-rekap-id="{{ $rekapId }}"
                                                       onchange="updateSelection()">
                                            </div>
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-start">{{ date('d/m/Y', strtotime($rk->tanggal ?? $rk->created_at)) }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($rk->transfer ?? 0, 0, ',', '.') }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($rk->sisa_lama ?? 0, 0, ',', '.') }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($totalFaktur, 0, ',', '.') }}</td>
                                        <td>{{ number_format($stckManualQty, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($stckManualNominal, 0, ',', '.') }}</td>
                                        <td>{{ number_format($stckCetakQty, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($stckCetakNominal, 0, ',', '.') }}</td>
                                        <td class="{{ $mutasi < 0 ? 'text-danger' : 'text-info' }}">
                                            @if($mutasi < 0)
                                            -Rp {{ number_format(abs($mutasi), 0, ',', '.') }}
                                            @else
                                            Rp {{ number_format($mutasi, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <td class="fw-semibold">Rp {{ number_format($totalWajib, 0, ',', '.') }}</td>
                                        <td class="fw-semibold">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
                                        <td>
                                            @if($sisaKurang > 0)
                                                <span class="text-danger fw-semibold d-block" style="font-size: 0.75rem;">KURANG</span>
                                                Rp {{ number_format($sisaKurang, 0, ',', '.') }}
                                            @else
                                                <span class="text-success fw-semibold d-block" style="font-size: 0.75rem;">SISA</span>
                                                Rp {{ number_format($sisaUang, 0, ',', '.') }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-2">
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary">Total Rekap: {{ $rekapGroups->count() }}</small>
                            <small class="text-secondary">Terpilih: <span id="rekapSelectedCount">0</span></small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- LOADING MODAL --}}
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--primary-color); border-bottom: none;">
                <h5 class="modal-title text-white">Memproses...</h5>
                <button type="button" class="btn-close btn-close-white" id="cancelProcessBtn"></button>
            </div>
            <div class="modal-body text-center">
                <div class="spinner-border text-primary mb-2" role="status" style="width: 2rem; height: 2rem;"></div>
                <p class="mb-0" style="font-size: 0.85rem;">Sedang menyiapkan dokumen...</p>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="manualCancelBtn">
                    <i class="bi bi-x-circle"></i> Batalkan
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// ============================================
// VARIABLES
// ============================================
let selectedFakturIds = [];
let selectedRekapIds = [];
let isProcessing = false;
let currentAbortController = null;

// ============================================
// SELECTION MANAGEMENT
// ============================================
function updateSelection() {
    selectedFakturIds = [];
    selectedRekapIds = [];

    // Ambil ID faktur yang dipilih
    $('.faktur-checkbox:checked').each(function() {
        selectedFakturIds.push($(this).val());
        const rekapId = $(this).data('rekap-id');
        if (rekapId && !selectedRekapIds.includes(String(rekapId))) {
            selectedRekapIds.push(String(rekapId));
            $(`.rekap-checkbox[value="${rekapId}"]`).prop('checked', true);
        }
    });

    // Ambil ID rekap yang dipilih
    $('.rekap-checkbox:checked').each(function() {
        const rekapId = $(this).val();
        if (!selectedRekapIds.includes(String(rekapId))) {
            selectedRekapIds.push(String(rekapId));
        }
    });

    $('#selectedIdsInput').val(JSON.stringify(selectedFakturIds));
    $('#selectedRekapIdsInput').val(JSON.stringify(selectedRekapIds));

    $('#fakturSelectedCount').text(selectedFakturIds.length);
    $('#rekapSelectedCount').text(selectedRekapIds.length);
    $('#selectedCountText').text(selectedFakturIds.length);
    $('#selectedRekapCountText').text(selectedRekapIds.length);

    $('#selectedSummary').toggle(selectedFakturIds.length + selectedRekapIds.length > 0);
    toggleActionButtons();
}

function toggleActionButtons() {
    const fakturChecked = $('#exportTableFaktur').is(':checked');
    const ringkasanChecked = $('#exportTableRingkasan').is(':checked');
    let canProceed = false;

    if (fakturChecked && ringkasanChecked) {
        canProceed = selectedFakturIds.length > 0 && selectedRekapIds.length > 0;
    } else if (fakturChecked) {
        canProceed = selectedFakturIds.length > 0;
    } else if (ringkasanChecked) {
        canProceed = selectedRekapIds.length > 0;
    }

    $('#exportBtn, #printBtn').prop('disabled', !canProceed);
}

// ============================================
// SELECT ALL FUNCTIONS
// ============================================
function toggleSelectAllFaktur(checkbox) {
    $('.faktur-checkbox').prop('checked', $(checkbox).is(':checked'));
    if ($(checkbox).is(':checked')) {
        $('.faktur-checkbox:checked').each(function() {
            const rekapId = $(this).data('rekap-id');
            if (rekapId) $(`.rekap-checkbox[value="${rekapId}"]`).prop('checked', true);
        });
    }
    updateSelection();
}

function toggleSelectAllRekap(checkbox) {
    $('.rekap-checkbox').prop('checked', $(checkbox).is(':checked'));
    if (!$(checkbox).is(':checked')) {
        selectedRekapIds.forEach(rekapId => {
            $(`.faktur-checkbox[data-rekap-id="${rekapId}"]`).prop('checked', false);
        });
    }
    updateSelection();
}

function selectAllFaktur() {
    $('#checkAllFaktur').prop('checked', true).trigger('click');
}

function selectAllRekap() {
    $('#checkAllRekap').prop('checked', true).trigger('click');
}

// ============================================
// COLUMN SELECTION FUNCTIONS
// ============================================
function selectAllFakturColumns() {
    $('.faktur-column-checkbox').prop('checked', true);
}

function deselectAllFakturColumns() {
    $('.faktur-column-checkbox').prop('checked', false);
}

function selectAllRingkasanColumns() {
    $('.ringkasan-column-checkbox').prop('checked', true);
}

function deselectAllRingkasanColumns() {
    $('.ringkasan-column-checkbox').prop('checked', false);
}

// ============================================
// FILTER FUNCTIONS
// ============================================
function loadWilayahBeranak(wilayahId) {
    const $wbFilter = $('#wilayahBeranakFilter');
    if (!wilayahId) {
        $wbFilter.html('<option value="">Semua Wilayah Beranak</option>').prop('disabled', true);
        return;
    }

    $wbFilter.html('<option value="">Loading...</option>');
    $.ajax({
        url: '{{ route("admin.export.rekap.getWilayahBeranak") }}',
        data: { wilayah_id: wilayahId },
        success: function(res) {
            $wbFilter.html('<option value="">Semua Wilayah Beranak</option>').prop('disabled', false);
            if (res.wilayahBeranaks?.length) {
                res.wilayahBeranaks.forEach(item => {
                    $wbFilter.append(`<option value="${item.id}">${item.nama}</option>`);
                });
            } else {
                $wbFilter.html('<option value="">Tidak ada data</option>').prop('disabled', true);
            }
        }
    });
}

// ============================================
// PROCESS FUNCTIONS
// ============================================
function showLoadingModal(title, message) {
    $('#loadingModal h5').text(title);
    $('#loadingModal p').text(message);
    new bootstrap.Modal(document.getElementById('loadingModal')).show();
}

function showErrorState(message) {
    $('#loadingModal .spinner-border').addClass('d-none');
    $('#loadingModal h5').text('Gagal');
    $('#loadingModal p').text(message);
    $('#cancelProcessBtn, #manualCancelBtn').prop('disabled', true);
    setTimeout(() => {
        $('#loadingModal').modal('hide');
        $('#loadingModal .spinner-border').removeClass('d-none');
    }, 2000);
}

function startPrintProcess() {
    if (!validateSelection('print')) return;

    isProcessing = true;
    currentAbortController = new AbortController();
    showLoadingModal('Memproses Print', 'Sedang menyiapkan dokumen...');
    executePrintProcess();
}

function startExportProcess() {
    if (!validateSelection('export')) return;

    isProcessing = true;
    currentAbortController = new AbortController();
    showLoadingModal('Memproses Export', 'Sedang mengekspor data...');
    executeExportProcess();
}

function validateSelection(type) {
    const fakturChecked = $('#exportTableFaktur').is(':checked');
    const ringkasanChecked = $('#exportTableRingkasan').is(':checked');
    const action = type === 'print' ? 'print' : 'export';

    if (!fakturChecked && !ringkasanChecked) {
        alert('Pilih minimal 1 tabel untuk di' + action + '!');
        return false;
    }

    if (fakturChecked && selectedFakturIds.length === 0) {
        alert('Pilih minimal 1 data faktur!');
        return false;
    }

    if (ringkasanChecked && selectedRekapIds.length === 0) {
        alert('Pilih minimal 1 data rekap!');
        return false;
    }

    return true;
}

async function executePrintProcess() {
    try {
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('selected_ids', JSON.stringify(selectedFakturIds));
        formData.append('selected_rekap_ids', JSON.stringify(selectedRekapIds));
        @if(request('search')) formData.append('search', '{{ request('search') }}'); @endif
        @if(request('start_date')) formData.append('start_date', '{{ request('start_date') }}'); @endif
        @if(request('end_date')) formData.append('end_date', '{{ request('end_date') }}'); @endif
        @if(request('kategori_id')) formData.append('kategori_id', '{{ request('kategori_id') }}'); @endif
        @if(request('wilayah_id')) formData.append('wilayah_id', '{{ request('wilayah_id') }}'); @endif
        @if(request('wilayah_beranak_id')) formData.append('wilayah_beranak_id', '{{ request('wilayah_beranak_id') }}'); @endif
        @if(request('status')) formData.append('status', '{{ request('status') }}'); @endif

        if ($('#exportTableFaktur').is(':checked')) formData.append('export_tables[]', 'faktur');
        if ($('#exportTableRingkasan').is(':checked')) formData.append('export_tables[]', 'ringkasan');

        $('input[name="faktur_columns[]"]:checked').each(function() {
            formData.append('faktur_columns[]', $(this).val());
        });
        $('input[name="ringkasan_columns[]"]:checked').each(function() {
            formData.append('ringkasan_columns[]', $(this).val());
        });

        formData.append('title', $('#fileTitle').val());

        const response = await fetch("{{ route('admin.print.rekap') }}", {
            method: 'POST',
            body: formData,
            signal: currentAbortController.signal
        });

        if (!response.ok) throw new Error('Gagal menghubungi server');

        const html = await response.text();
        $('#loadingModal').modal('hide');
        isProcessing = false;

        const printWindow = window.open('', '_blank');
        printWindow.document.write(html);
        printWindow.document.close();

    } catch (error) {
        if (error.name !== 'AbortError') {
            showErrorState('Gagal memproses print');
            console.error(error);
        }
        isProcessing = false;
    }
}

async function executeExportProcess() {
    try {
        updateSelection();
        const formData = new FormData(document.getElementById('exportForm'));

        const response = await fetch("{{ route('admin.export.excel') }}", {
            method: 'POST',
            body: formData,
            signal: currentAbortController.signal
        });

        if (!response.ok) throw new Error('Gagal menghubungi server');

        const blob = await response.blob();
        $('#loadingModal').modal('hide');
        isProcessing = false;

        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'rekap-keuangan-' + new Date().toISOString().slice(0,10) + '.xlsx';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);

    } catch (error) {
        if (error.name !== 'AbortError') {
            showErrorState('Gagal melakukan export');
            console.error(error);
        }
        isProcessing = false;
    }
}

function cancelCurrentProcess() {
    if (currentAbortController) {
        currentAbortController.abort();
        $('#loadingModal').modal('hide');
        isProcessing = false;
        currentAbortController = null;
    }
}

// ============================================
// EVENT LISTENERS
// ============================================
$(document).ready(function() {
    $('#kategoriFilter').change(() => $('#filterForm').submit());

    $('#wilayahFilter').change(function() {
        loadWilayahBeranak($(this).val());
        setTimeout(() => $('#filterForm').submit(), 300);
    });

    $('#wilayahBeranakFilter, #statusFilter, #startDateFilter, #endDateFilter').change(() => $('#filterForm').submit());

    $('#searchInput').keyup(e => { if (e.key === 'Enter') $('#filterForm').submit(); });

    $('#cancelProcessBtn, #manualCancelBtn').click(e => { e.preventDefault(); cancelCurrentProcess(); });

    $('#exportTableFaktur, #exportTableRingkasan').change(toggleActionButtons);

    $('.ringkasan-column-checkbox').change(function() {
        const val = $(this).val();
        if (val.includes('qty') && $(this).is(':checked')) {
            $(`.ringkasan-column-checkbox[value="${val.replace('qty', 'nominal')}"]`).prop('checked', true);
        } else if (val.includes('nominal') && $(this).is(':checked')) {
            $(`.ringkasan-column-checkbox[value="${val.replace('nominal', 'qty')}"]`).prop('checked', true);
        }
    });

    if (!$('#wilayahFilter').val()) {
        $('#wilayahBeranakFilter').prop('disabled', true).html('<option value="">Semua Wilayah Beranak</option>');
    }

    updateSelection();
});
</script>
@endsection