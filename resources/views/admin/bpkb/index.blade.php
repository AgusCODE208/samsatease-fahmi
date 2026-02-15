@extends('layouts.app')

@section('title', 'Data BPKB')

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

    /* SOLID BADGES */
    .badge.bg-primary { background-color: var(--primary-color) !important; color: white !important; border: none !important; }
    .badge.bg-success { background-color: var(--success) !important; color: white !important; border: none !important; }
    .badge.bg-info { background-color: var(--info) !important; color: white !important; border: none !important; }
    .badge.bg-warning { background-color: var(--warning) !important; color: white !important; border: none !important; }
    .badge.bg-danger { background-color: var(--danger) !important; color: white !important; border: none !important; }
    .badge.bg-secondary { background-color: var(--secondary-color) !important; color: white !important; border: none !important; }
    .badge.bg-purple { background-color: #7c3aed !important; color: white !important; border: none !important; }

    /* TRANSPARENT BADGES - BG-OPACITY-10 */
    .badge.bg-primary.bg-opacity-10 {
        background-color: rgba(10, 92, 140, 0.1) !important;
        color: var(--primary-color) !important;
        border: 1px solid rgba(10, 92, 140, 0.2) !important;
    }
    .badge.bg-success.bg-opacity-10 {
        background-color: rgba(14, 124, 74, 0.1) !important;
        color: var(--success) !important;
        border: 1px solid rgba(14, 124, 74, 0.2) !important;
    }
    .badge.bg-warning.bg-opacity-10 {
        background-color: rgba(154, 92, 14, 0.1) !important;
        color: var(--warning) !important;
        border: 1px solid rgba(154, 92, 14, 0.2) !important;
    }
    .badge.bg-info.bg-opacity-10 {
        background-color: rgba(10, 106, 116, 0.1) !important;
        color: var(--info) !important;
        border: 1px solid rgba(10, 106, 116, 0.2) !important;
    }
    .badge.bg-danger.bg-opacity-10 {
        background-color: rgba(161, 43, 43, 0.1) !important;
        color: var(--danger) !important;
        border: 1px solid rgba(161, 43, 43, 0.2) !important;
    }
    .badge.bg-secondary.bg-opacity-10 {
        background-color: rgba(75, 85, 99, 0.1) !important;
        color: var(--secondary-color) !important;
        border: 1px solid rgba(75, 85, 99, 0.2) !important;
    }

    /* STATUS BADGES - PASTEL */
    .badge.status-belum {
        background-color: #fff3cd !important;
        color: #856404 !important;
        border: 1px solid #ffeeba !important;
    }
    .badge.status-printed {
        background-color: #d1ecf1 !important;
        color: #0c5460 !important;
        border: 1px solid #bee5eb !important;
    }
    .badge.status-exported {
        background-color: #d4edda !important;
        color: #155724 !important;
        border: 1px solid #c3e6cb !important;
    }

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

    /* CARD STYLING - MINIMALIS */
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

    /* STATS CARD */
    .stats-card {
        background: #f9fafb !important;
        border-radius: 0.25rem;
        padding: 0.5rem;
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
    .form-check-input:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* ==========================================
       STICKY HEADER
       ========================================== */
    .sticky-header thead th {
        position: sticky;
        top: 0;
        background: white;
        z-index: 5;
        border-bottom: 1px solid #dee2e6;
    }

    /* ==========================================
       DEALER ITEM STYLING - KONSISTEN
       ========================================== */
    .dealer-item {
        cursor: pointer;
        transition: background-color 0.2s;
        padding: 0.75rem !important;
    }
    .dealer-item:hover {
        background-color: #f9fafb !important;
    }
    .dealer-item.selected {
        background-color: rgba(10, 92, 140, 0.1) !important;
        border-left: 3px solid var(--primary-color) !important;
    }

    /* ==========================================
       SCROLLBAR STYLING
       ========================================== */
    #dealerListContainer::-webkit-scrollbar {
        width: 6px;
    }
    #dealerListContainer::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    #dealerListContainer::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    #dealerListContainer::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* ==========================================
       TABLE ROW STATUS
       ========================================== */
    tr[data-status="printed"] {
        background-color: rgba(10, 106, 116, 0.03) !important;
    }
    tr[data-status="exported"] {
        background-color: rgba(14, 124, 74, 0.03) !important;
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
        .btn-sm { font-size: 0.75rem !important; padding: 0.2rem 0.4rem !important; }
        .d-flex.gap-2 { gap: 0.25rem !important; }
        .table th, .table td { padding: 0.35rem 0.4rem !important; }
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
                Data BPKB
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">BPKB</li>
                </ol>
            </nav>
        </div>

        @if(request('dealer_id'))
        <div>
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#pilihDealerModal">
                <i class="bi bi-arrow-repeat me-1"></i> Ganti Dealer
            </button>
        </div>
        @endif
    </div>

    {{-- QUICK STATS --}}
    @if(request('dealer_id') && isset($fakturs))
    @php
        $total = $fakturs->total();
        $bpkb_ready = $fakturs->where(function($item) {
            return !empty($item->bpkb) && !empty($item->bpkb->no_bpkb);
        })->count();
        $stnk_ready = $fakturs->where(function($item) {
            return !empty($item->stnk) && !empty($item->stnk->no_polisi);
        })->count();

        $belum = $fakturs->where(function($item) {
            return empty($item->bpkb->exported_at) && empty($item->bpkb->printed_at);
        })->count();
        $printed = $fakturs->where(function($item) {
            return !empty($item->bpkb->printed_at) && empty($item->bpkb->exported_at);
        })->count();
        $exported = $fakturs->where(function($item) {
            return !empty($item->bpkb->exported_at);
        })->count();
    @endphp
    <div class="row mb-3 g-1">
        <div class="col-6 col-md-3">
            <div class="stats-card">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-file-text text-primary"></i>
                    <div>
                        <small class="text-secondary d-block">Total Data</small>
                        <span class="fw-semibold">{{ $total }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle text-success"></i>
                    <div>
                        <small class="text-secondary d-block">BPKB Tersedia</small>
                        <span class="fw-semibold">{{ $bpkb_ready }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-car-front text-warning"></i>
                    <div>
                        <small class="text-secondary d-block">STNK Tersedia</small>
                        <span class="fw-semibold">{{ $stnk_ready }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-info"></i>
                    <div>
                        <small class="text-secondary d-block">Belum Diproses</small>
                        <span class="fw-semibold">{{ $belum }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- DEALER INFO --}}
    @if(request('dealer_id') && isset($selectedDealer))
    <div class="alert alert-info border-0 mb-3 p-2">
        <div class="d-flex align-items-center">
            <i class="bi bi-shop me-2"></i>
            <div>
                <strong>Dealer Aktif:</strong> {{ $selectedDealer->nama_dealer ?? '-' }}
                <button type="button" class="btn btn-sm btn-link text-primary ms-2 p-0" data-bs-toggle="modal" data-bs-target="#pilihDealerModal">
                    <i class="bi bi-arrow-repeat"></i> Ganti
                </button>
            </div>
        </div>
    </div>
    @endif

    {{-- MAIN CONTENT --}}
    @if(request('dealer_id'))
        {{-- FILTER SECTION --}}
        <div class="card border-0 mb-3">
            <div class="card-body p-2">
                <form method="GET" action="{{ route('admin.bpkb.index') }}" id="filterForm">
                    <input type="hidden" name="dealer_id" value="{{ request('dealer_id') }}">

                    <div class="row g-1 align-items-end">
                        <div class="col-12 col-md-3">
                            <label class="form-label mb-0">Cari (Nama / No BPKB / No Polisi)</label>
                            <input type="text"
                                   name="search"
                                   id="searchInput"
                                   class="form-control form-control-sm"
                                   placeholder="Nama, No BPKB, No Polisi..."
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label mb-0">Status</label>
                            <select name="status" id="statusFilter" class="form-select form-select-sm">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua</option>
                                <option value="belum" {{ !request()->has('status') || request('status') == 'belum' ? 'selected' : '' }}>Belum Diproses</option>
                                <option value="printed" {{ request('status') == 'printed' ? 'selected' : '' }}>Sudah Print</option>
                                <option value="exported" {{ request('status') == 'exported' ? 'selected' : '' }}>Sudah Export</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label mb-0">Tanggal Mulai</label>
                            <input type="date"
                                   name="start_date"
                                   id="startDateFilter"
                                   class="form-control form-control-sm"
                                   value="{{ request('start_date') }}">
                        </div>

                        <div class="col-12 col-md-2">
                            <label class="form-label mb-0">Tanggal Selesai</label>
                            <input type="date"
                                   name="end_date"
                                   id="endDateFilter"
                                   class="form-control form-control-sm"
                                   value="{{ request('end_date') }}">
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-primary w-100">
                                    <i class="bi bi-funnel"></i> Filter
                                </button>
                                @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
                                <a href="{{ route('admin.bpkb.index', ['dealer_id' => request('dealer_id')]) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ALERT DEFAULT FILTER --}}
        @if(!request()->has('status'))
        <div class="alert alert-warning border-0 mb-2 p-2" style="font-size: 0.8rem;">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-info-circle"></i>
                <div>
                    <strong>Info:</strong> Menampilkan hanya data <strong>Belum Diproses</strong> secara default.
                    Gunakan filter <strong>Status → Semua</strong> untuk melihat semua data.
                    Data yang sudah diproses <strong>tetap bisa diprint/export ulang</strong>.
                </div>
            </div>
        </div>
        @endif

        {{-- EXPORT SETTINGS & DATA --}}
        <div class="row g-3">
            {{-- KOLOM KIRI: SETTINGS --}}
            <div class="col-12 col-lg-4">
                <div class="card border-0 h-100">
                    <div class="card-header">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-gear me-2"></i>Pengaturan Export/Print
                        </h5>
                    </div>
                    <div class="card-body p-2">
                        {{-- SUMMARY SELECTED DATA --}}
                        <div class="alert alert-warning border-0 p-2 mb-2" id="selectedSummary" style="display: none;">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle"></i>
                                <div style="font-size: 0.8rem;">
                                    <span id="selectedCountText">0</span> data BPKB dipilih
                                    <br>
                                    <small class="text-secondary" id="selectedStatusInfo"></small>
                                </div>
                            </div>
                        </div>

                        {{-- RESET STATUS SECTION --}}
                        <div class="alert alert-secondary border-0 p-2 mb-2" id="resetStatusSection" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-arrow-clockwise"></i>
                                    <span style="font-size: 0.8rem;">Reset Status</span>
                                </div>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="resetSelected('reset_print')" title="Reset Print">
                                        <i class="bi bi-printer"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="resetSelected('reset_export')" title="Reset Export">
                                        <i class="bi bi-file-excel"></i>
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary" onclick="resetSelected('reset_all')" title="Reset Semua">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="exportFormContainer">
                            <input type="hidden" name="dealer_id" id="dealerIdInput" value="{{ request('dealer_id') }}">
                            <input type="hidden" name="selected_ids" id="selectedIdsInput" value="">

                            {{-- PILIHAN KOLOM --}}
                            <div class="mb-2" id="bpkbColumnsSection">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0">Kolom Tabel</label>
                                    <div>
                                        <button type="button" class="btn btn-xs btn-outline-primary" onclick="selectAllBpkbColumns()">Semua</button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary" onclick="deselectAllBpkbColumns()">Batal</button>
                                    </div>
                                </div>
                                <div class="row g-1">
                                    @php
                                        $bpkbColumns = [
                                            'no' => 'No',
                                            'nama' => 'Nama',
                                            'kode_bpkb' => 'Kode BPKB',
                                            'no_bpkb' => 'No BPKB',
                                            'no_polisi' => 'No Polisi',
                                        ];
                                    @endphp
                                    @foreach($bpkbColumns as $key => $label)
                                    <div class="col-6 mb-1">
                                        <div class="form-check">
                                            <input class="form-check-input bpkb-column-checkbox"
                                                   type="checkbox"
                                                   name="bpkb_columns[]"
                                                   value="{{ $key }}"
                                                   id="bpkbCol_{{ $key }}"
                                                   checked>
                                            <label class="form-check-label" for="bpkbCol_{{ $key }}" style="font-size: 0.8rem;">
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
                                       value="Data BPKB {{ $selectedDealer->nama_dealer ?? '' }} {{ date('F Y') }}"
                                       class="form-control form-control-sm">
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
                        </div>

                        {{-- INFO PANEL --}}
                        <div class="alert alert-info border-0 p-2 mt-2 mb-0" style="font-size: 0.8rem;">
                            <div class="d-flex gap-2">
                                <i class="bi bi-info-circle"></i>
                                <div>
                                    <span class="fw-semibold">Tips:</span>
                                    <ul class="mb-0 ps-3">
                                        <li>Pilih data di tabel sebelah kanan</li>
                                        <li>Button akan aktif jika data dipilih</li>
                                        <li>Data yang sudah diproses tetap bisa dipilih</li>
                                        <li>Gunakan filter "Semua" untuk melihat semua data</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: DATA --}}
            <div class="col-12 col-lg-8">
                <div class="card border-0">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-file-text me-2"></i>Data BPKB
                                @if(!request()->has('status'))
                                <span class="badge status-belum ms-1" style="font-size: 0.75rem;">Default: Belum</span>
                                @endif
                            </h5>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" onclick="selectAllValidBpkb()">
                                    <i class="bi bi-check-all"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAllBpkb()">
                                    <i class="bi bi-x-circle"></i> Batal
                                </button>
                            </div>
                        </div>
                        @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
                        <div class="mt-1">
                            <small class="text-secondary">
                                <i class="bi bi-funnel"></i> Filter:
                                @if(request('search')) "{{ request('search') }}" @endif
                                @if(request('status'))
                                    @if(request('status') == 'all') Semua
                                    @elseif(request('status') == 'belum') Belum
                                    @elseif(request('status') == 'printed') Print
                                    @elseif(request('status') == 'exported') Export
                                    @endif
                                @endif
                                @if(request('start_date') && request('end_date'))
                                    · {{ date('d/m/Y', strtotime(request('start_date'))) }} - {{ date('d/m/Y', strtotime(request('end_date'))) }}
                                @endif
                            </small>
                        </div>
                        @endif
                    </div>
                    <div class="card-body p-2">
                        @if(!isset($fakturs) || $fakturs->isEmpty())
                        <div class="text-center py-4">
                            <i class="bi bi-file-text fs-2 text-secondary"></i>
                            <p class="mt-2 mb-0">Tidak ada data BPKB</p>
                            @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
                            <a href="{{ route('admin.bpkb.index', ['dealer_id' => request('dealer_id')]) }}" class="btn btn-sm btn-outline-secondary mt-2">Reset Filter</a>
                            @endif
                        </div>
                        @else
                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0 sticky-header">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th rowspan="2" style="width: 40px;">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="checkAllBpkb"
                                                    onclick="toggleSelectAllBpkb(this)">
                                            </div>
                                        </th>
                                        <th rowspan="2" style="width: 40px;">NO</th>
                                        <th rowspan="2" class="text-start">NAMA</th>
                                        <th colspan="2">NO BPKB</th>
                                        <th rowspan="2">NO POLISI</th>
                                    </tr>
                                    <tr class="text-center">
                                        <th>KODE</th>
                                        <th>NOMOR</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($fakturs as $i => $faktur)
                                    @php
                                        $bpkb = $faktur->bpkb ?? null;
                                        $stnk = $faktur->stnk ?? null;

                                        $status = 'belum';
                                        if ($bpkb) {
                                            if ($bpkb->printed_at && !$bpkb->exported_at) {
                                                $status = 'printed';
                                            } elseif ($bpkb->exported_at) {
                                                $status = 'exported';
                                            }
                                        }
                                    @endphp
                                    <tr data-status="{{ $status }}" data-id="{{ $faktur->id }}">
                                        <td class="text-center">
                                            <div class="form-check">
                                                <input class="form-check-input bpkb-checkbox"
                                                    type="checkbox"
                                                    value="{{ $bpkb ? $bpkb->id : $faktur->id }}"
                                                    data-status="{{ $status }}"
                                                    onchange="updateSelection()"
                                                    {{ !$bpkb ? 'disabled' : '' }}>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $fakturs->firstItem() + $i }}</td>
                                        <td>{{ $faktur->nama_pemilik ?? '-' }}</td>
                                        <td class="text-center">
                                            @if($faktur->wilayah->kode_bpkb ?? false)
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $faktur->wilayah->kode_bpkb }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($bpkb && $bpkb->no_bpkb)
                                                <span class="badge status-{{ $status }}">{{ $bpkb->no_bpkb }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($stnk && $stnk->no_polisi)
                                                <span class="badge bg-info bg-opacity-10 text-info">{{ $stnk->no_polisi }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- PAGINATION --}}
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-2 pt-2 border-top">
                            <small class="text-secondary mb-2 mb-md-0">
                                Menampilkan {{ $fakturs->firstItem() }}-{{ $fakturs->lastItem() }} dari {{ $fakturs->total() }} data
                            </small>
                            <div class="pagination-wrapper">
                                {{ $fakturs->withQueryString()->links() }}
                            </div>
                        </div>

                        <div class="mt-2">
                            <div class="d-flex justify-content-between">
                                <small class="text-secondary">Total Data: {{ $fakturs->total() }}</small>
                                <small class="text-secondary">Terpilih: <span id="bpkbSelectedCount">0</span></small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- TAMPILAN SAAT BELUM PILIH DEALER --}}
        <div class="card border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-shop fs-1 text-secondary"></i>
                <h5 class="mt-3 mb-2">Silakan Pilih Dealer Terlebih Dahulu</h5>
                <p class="text-secondary mb-3" style="font-size: 0.9rem;">Pilih dealer untuk melihat data BPKB</p>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#pilihDealerModal">
                    <i class="bi bi-shop me-1"></i> Pilih Dealer
                </button>
            </div>
        </div>
    @endif
</div>

{{-- MODAL PILIH DEALER - FIX WARNA! --}}
<div class="modal fade" id="pilihDealerModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--primary-color); border-bottom: none;">
                <h5 class="modal-title text-white">
                    <i class="bi bi-shop me-2"></i>Pilih Dealer
                </h5>
                @if(request('dealer_id'))
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                @endif
            </div>
            <div class="modal-body p-0">
                <div class="p-3 border-bottom">
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" id="searchDealerInput"
                               placeholder="Cari dealer..." style="font-size: 0.85rem;">
                    </div>
                </div>
                <div id="dealerListContainer" style="max-height: 350px; overflow-y: auto;">
                    @forelse($dealers as $dealer)
                    @php
                        $total = $dealer->fakturs_count ?? 0;
                        $bpkbReady = $dealer->bpkb_ready_count ?? 0;
                        $stnkReady = $dealer->stnk_ready_count ?? 0;
                        $percentage = $total > 0 ? round($bpkbReady / $total * 100, 1) : 0;
                    @endphp
                    <div class="dealer-item p-3 border-bottom {{ request('dealer_id') == $dealer->id ? 'selected' : '' }}"
                         data-id="{{ $dealer->id }}"
                         data-name="{{ $dealer->nama_dealer }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold" style="color: var(--primary-color); font-size: 0.95rem;">
                                        {{ $dealer->nama_dealer }}
                                    </span>
                                    @if($dealer->kode_dealer)
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $dealer->kode_dealer }}</span>
                                    @endif
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-file-text"></i> Total: {{ $total }}
                                    </span>
                                    <span class="badge bg-success bg-opacity-10 text-success">
                                        <i class="bi bi-check-circle"></i> BPKB: {{ $bpkbReady }}
                                    </span>
                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                        <i class="bi bi-car-front"></i> STNK: {{ $stnkReady }}
                                    </span>
                                    <small class="text-secondary">
                                        <i class="bi bi-percent"></i> {{ $percentage }}%
                                    </small>
                                </div>
                            </div>
                            <div class="ms-3">
                                <i class="bi bi-chevron-right text-secondary"></i>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="bi bi-shop fs-2 text-secondary"></i>
                        <p class="text-secondary mt-2">Tidak ada dealer tersedia</p>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="modal-footer border-0">
                <form method="GET" action="{{ route('admin.bpkb.index') }}" id="dealerForm" class="w-100">
                    <input type="hidden" name="dealer_id" id="selectedDealerId" value="{{ request('dealer_id') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearDealerSelection()">
                            <i class="bi bi-x-circle"></i> Reset
                        </button>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-secondary me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-primary" id="selectDealerBtn" @if(!request('dealer_id')) disabled @endif>
                                <i class="bi bi-eye"></i> Lihat Data
                            </button>
                        </div>
                    </div>
                </form>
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

{{-- FORM RESET STATUS --}}
<form id="resetStatusForm" action="{{ route('admin.bpkb.reset') }}" method="POST" style="display: none;">
    @csrf
    @method('POST')
    <input type="hidden" name="action" id="resetAction">
    <input type="hidden" name="bpkb_ids" id="resetBpkbIds">
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// ============================================
// VARIABLES
// ============================================
let selectedBpkbIds = [];
let isProcessing = false;
let currentAbortController = null;
const CSRF_TOKEN = '{{ csrf_token() }}';
const CURRENT_DEALER_ID = '{{ request('dealer_id') }}';

// ============================================
// SELECTION MANAGEMENT
// ============================================
function updateSelection() {
    selectedBpkbIds = [];
    let belumCount = 0, printedCount = 0, exportedCount = 0;

    $('.bpkb-checkbox:checked').each(function() {
        const id = $(this).val();
        const status = $(this).data('status');
        selectedBpkbIds.push(id);

        if (status === 'belum') belumCount++;
        else if (status === 'printed') printedCount++;
        else if (status === 'exported') exportedCount++;
    });

    $('#selectedIdsInput').val(JSON.stringify(selectedBpkbIds));
    $('#bpkbSelectedCount, #selectedCountText').text(selectedBpkbIds.length);

    let statusInfo = [];
    if (belumCount > 0) statusInfo.push(`${belumCount} belum`);
    if (printedCount > 0) statusInfo.push(`${printedCount} print`);
    if (exportedCount > 0) statusInfo.push(`${exportedCount} export`);
    $('#selectedStatusInfo').text(statusInfo.join(', '));

    if (selectedBpkbIds.length > 0) {
        $('#selectedSummary').show();
        $('#resetStatusSection').toggle(printedCount > 0 || exportedCount > 0);
    } else {
        $('#selectedSummary, #resetStatusSection').hide();
    }

    toggleActionButtons();
}

function toggleActionButtons() {
    const canProceed = selectedBpkbIds.length > 0 && $('.bpkb-column-checkbox:checked').length > 0;
    $('#exportBtn, #printBtn').prop('disabled', !canProceed);
}

// ============================================
// SELECT ALL FUNCTIONS
// ============================================
function toggleSelectAllBpkb(checkbox) {
    $('.bpkb-checkbox:not(:disabled)').prop('checked', $(checkbox).is(':checked'));
    updateSelection();
}

function selectAllValidBpkb() {
    $('.bpkb-checkbox:not(:disabled)').prop('checked', true);
    $('#checkAllBpkb').prop('checked', true);
    updateSelection();
}

function deselectAllBpkb() {
    $('.bpkb-checkbox').prop('checked', false);
    $('#checkAllBpkb').prop('checked', false);
    updateSelection();
}

// ============================================
// COLUMN SELECTION
// ============================================
function selectAllBpkbColumns() {
    $('.bpkb-column-checkbox').prop('checked', true);
    toggleActionButtons();
}

function deselectAllBpkbColumns() {
    $('.bpkb-column-checkbox').prop('checked', false);
    toggleActionButtons();
}

// ============================================
// RESET STATUS
// ============================================
function resetSelected(action) {
    if (selectedBpkbIds.length === 0) {
        alert('Pilih data terlebih dahulu!');
        return;
    }

    if (!confirm('Reset status data terpilih?')) return;

    $('#resetAction').val(action);
    $('#resetBpkbIds').val(JSON.stringify(selectedBpkbIds));
    $('#resetStatusForm').submit();
}

// ============================================
// DEALER SELECTION
// ============================================
function clearDealerSelection() {
    $('.dealer-item').removeClass('selected');
    $('#selectedDealerId').val('');
    $('#selectDealerBtn').prop('disabled', true);
    $('#searchDealerInput').val('');
    $('.dealer-item').show();
    $('#noResultsMessage').remove();
}

// ============================================
// LOADING MODAL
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

function cancelCurrentProcess() {
    if (currentAbortController) {
        currentAbortController.abort();
        $('#loadingModal').modal('hide');
        isProcessing = false;
        currentAbortController = null;
    }
}

// ============================================
// PROCESS FUNCTIONS
// ============================================
function startPrintProcess() {
    if (!CURRENT_DEALER_ID) {
        alert('Pilih dealer terlebih dahulu!');
        $('#pilihDealerModal').modal('show');
        return;
    }

    if (selectedBpkbIds.length === 0) {
        alert('Pilih minimal 1 data!');
        return;
    }

    isProcessing = true;
    currentAbortController = new AbortController();
    showLoadingModal('Memproses Print', 'Menyiapkan dokumen...');
    executePrintProcess();
}

async function executePrintProcess() {
    try {
        const formData = new FormData();
        formData.append('_token', CSRF_TOKEN);
        formData.append('dealer_id', CURRENT_DEALER_ID);
        formData.append('selected_ids', JSON.stringify(selectedBpkbIds));
        formData.append('title', $('#fileTitle').val());

        $('input[name="bpkb_columns[]"]:checked').each(function() {
            formData.append('bpkb_columns[]', $(this).val());
        });

        const response = await fetch("{{ route('admin.bpkb.print') }}", {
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
        printWindow.focus();
        setTimeout(() => printWindow.print(), 500);

    } catch (error) {
        if (error.name !== 'AbortError') {
            showErrorState('Gagal memproses print');
            console.error(error);
        }
        isProcessing = false;
    }
}

function startExportProcess() {
    if (!CURRENT_DEALER_ID) {
        alert('Pilih dealer terlebih dahulu!');
        $('#pilihDealerModal').modal('show');
        return;
    }

    if (selectedBpkbIds.length === 0) {
        alert('Pilih minimal 1 data!');
        return;
    }

    isProcessing = true;
    currentAbortController = new AbortController();
    showLoadingModal('Memproses Export', 'Mengekspor data...');
    executeExportProcess();
}

async function executeExportProcess() {
    try {
        const formData = new FormData();
        formData.append('_token', CSRF_TOKEN);
        formData.append('dealer_id', CURRENT_DEALER_ID);
        formData.append('selected_ids', JSON.stringify(selectedBpkbIds));
        formData.append('title', $('#fileTitle').val());

        $('input[name="bpkb_columns[]"]:checked').each(function() {
            formData.append('bpkb_columns[]', $(this).val());
        });

        const response = await fetch("{{ route('admin.bpkb.export.excel') }}", {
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
        a.download = `BPKB_${new Date().getTime()}.xlsx`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);

    } catch (error) {
        if (error.name !== 'AbortError') {
            showErrorState('Gagal export');
            console.error(error);
        }
        isProcessing = false;
    }
}

// ============================================
// EVENT LISTENERS
// ============================================
$(document).ready(function() {
    // Filter auto submit
    $('#statusFilter, #startDateFilter, #endDateFilter').change(() => $('#filterForm').submit());
    $('#searchInput').keyup(e => { if (e.key === 'Enter') $('#filterForm').submit(); });

    // Cancel buttons
    $('#cancelProcessBtn, #manualCancelBtn').click(e => { e.preventDefault(); cancelCurrentProcess(); });

    // Dealer selection
    @if(request('dealer_id'))
        $('#selectedDealerId').val('{{ request('dealer_id') }}');
        $('#selectDealerBtn').prop('disabled', false);
        $(`.dealer-item[data-id="{{ request('dealer_id') }}"]`).addClass('selected');
    @endif

    $('.dealer-item').click(function() {
        $('.dealer-item').removeClass('selected');
        $(this).addClass('selected');
        $('#selectedDealerId').val($(this).data('id'));
        $('#selectDealerBtn').prop('disabled', false);
        $('#selectDealerBtn').html(`<i class="bi bi-eye"></i> Lihat Data ${$(this).data('name').substring(0, 20)}`);
    });

    // Search dealer
    $('#searchDealerInput').on('keyup', function() {
        const search = $(this).val().toLowerCase();
        $('.dealer-item').each(function() {
            $(this).toggle($(this).data('name').toLowerCase().includes(search));
        });

        if ($('.dealer-item:visible').length === 0 && $('#noResultsMessage').length === 0) {
            $('#dealerListContainer').append(`
                <div class="text-center py-4" id="noResultsMessage">
                    <i class="bi bi-search fs-2 text-secondary"></i>
                    <p class="text-secondary mt-2">Tidak ditemukan dealer</p>
                </div>
            `);
        } else {
            $('#noResultsMessage').remove();
        }
    });

    $('#pilihDealerModal').on('hidden.bs.modal', function() {
        $('#searchDealerInput').val('');
        $('.dealer-item').show();
        $('#noResultsMessage').remove();
    });

    // Initial update
    updateSelection();
});
</script>
@endsection
