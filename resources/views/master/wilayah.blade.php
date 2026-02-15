@extends('layouts.app')

@section('title', 'Master Wilayah & Biaya')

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

    /* FORM */
    .form-control, .form-select {
        font-size: 0.9rem !important;
        padding: 0.3rem 0.5rem !important;
        border-color: #e5e7eb !important;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(10, 92, 140, 0.1);
        border-color: var(--primary-color) !important;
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
        background-color: var(--light) !important;
        border-color: #e5e7eb !important;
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
    .fs-5 { font-size: 1.1rem !important; } /* Untuk stats angka */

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
    .card-footer {
        padding: 0.6rem 0.75rem !important;
        background: white !important;
        border-top: 1px solid #e5e7eb !important;
    }
    .card:hover {
        transform: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05) !important;
    }

    /* ==========================================
       STATS ICON CIRCLE - FIX WARNA
       ========================================== */
    .stats-icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 1;
        background-color: rgba(10, 92, 140, 0.1) !important;
        flex-shrink: 0;
    }
    .stats-icon-circle i {
        font-size: 1.2rem !important;
        color: var(--primary-color) !important;
    }

    /* ==========================================
       MODAL ICON CIRCLE
       ========================================== */
    .modal-icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 1;
        background-color: rgba(10, 92, 140, 0.1) !important;
        flex-shrink: 0;
    }
    .modal-icon-circle i {
        font-size: 1.3rem !important;
        color: var(--primary-color) !important;
    }
    .modal-icon-circle i.text-danger {
        color: var(--danger) !important;
    }
    .modal-icon-circle[style*="background: rgba(161, 43, 43, 0.05)"] {
        background-color: rgba(161, 43, 43, 0.1) !important;
    }

    /* ==========================================
       ALERT ICON CIRCLE
       ========================================== */
    .alert-icon-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 1;
        background-color: rgba(75, 85, 99, 0.1) !important;
        flex-shrink: 0;
    }
    .alert-icon-circle i {
        font-size: 0.9rem !important;
        color: var(--secondary-color) !important;
    }
    .alert-icon-circle i.text-success {
        color: var(--success) !important;
    }
    .alert-icon-circle i.text-danger {
        color: var(--danger) !important;
    }
    .alert-icon-circle i.text-warning {
        color: var(--warning) !important;
    }
    .alert-icon-circle i.text-info {
        color: var(--info) !important;
    }

    /* ==========================================
       ACTION BUTTONS - OUTLINE STYLE
       ========================================== */
    .btn-action {
        background: transparent !important;
        color: var(--secondary-color) !important;
        border: 1px solid #e5e7eb !important;
        font-size: 0.75rem !important;
        padding: 0.2rem 0.5rem !important;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        border-radius: 0.2rem;
        transition: all 0.2s;
    }
    .btn-action:hover {
        background: rgba(10, 92, 140, 0.05) !important;
        border-color: rgba(10, 92, 140, 0.3) !important;
        color: var(--primary-color) !important;
    }
    .btn-action.text-danger {
        color: var(--danger) !important;
    }
    .btn-action.text-danger:hover {
        background: rgba(161, 43, 43, 0.05) !important;
        border-color: rgba(161, 43, 43, 0.3) !important;
        color: var(--danger) !important;
    }
    .btn-action.text-warning {
        color: var(--warning) !important;
    }
    .btn-action.text-warning:hover {
        background: rgba(154, 92, 14, 0.05) !important;
        border-color: rgba(154, 92, 14, 0.3) !important;
        color: var(--warning) !important;
    }
    .btn-action.text-info {
        color: var(--info) !important;
    }
    .btn-action.text-info:hover {
        background: rgba(10, 106, 116, 0.05) !important;
        border-color: rgba(10, 106, 116, 0.3) !important;
        color: var(--info) !important;
    }
    .btn-action.text-success {
        color: var(--success) !important;
    }
    .btn-action.text-success:hover {
        background: rgba(14, 124, 74, 0.05) !important;
        border-color: rgba(14, 124, 74, 0.3) !important;
        color: var(--success) !important;
    }
    .btn-action i {
        font-size: 0.75rem !important;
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
    .btn-outline-secondary {
        border-color: #e5e7eb;
        color: var(--dark);
    }
    .btn-outline-secondary:hover {
        background-color: var(--light);
        border-color: #d1d5db;
        color: var(--dark);
    }

    /* ==========================================
       TABLE
       ========================================== */
    .table {
        font-size: 0.85rem !important;
    }
    .table th {
        font-weight: 600 !important;
        font-size: 0.85rem !important;
        color: var(--dark) !important;
        background: var(--light) !important;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 0.6rem 0.5rem !important;
    }
    .table td {
        font-size: 0.85rem !important;
        color: var(--dark) !important;
        border-bottom: 1px solid #e5e7eb !important;
        padding: 0.6rem 0.5rem !important;
        vertical-align: middle;
    }

    /* ==========================================
       ALERT - FIX BORDER LEFT
       ========================================== */
    .alert {
        padding: 0.5rem 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.9rem !important;
        border: none !important;
        border-left: 3px solid var(--success) !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        background: white !important;
    }
    .alert-success {
        border-left-color: var(--success) !important;
    }
    .alert-danger {
        border-left-color: var(--danger) !important;
    }
    .alert-warning {
        border-left-color: var(--warning) !important;
    }

    /* ==========================================
       PAGINATION
       ========================================== */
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
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    /* ==========================================
       BORDER
       ========================================== */
    .border {
        border: 1px solid #e5e7eb !important;
    }
    .border-top {
        border-top: 1px solid #e5e7eb !important;
    }
    .border-bottom {
        border-bottom: 1px solid #e5e7eb !important;
    }

    /* ==========================================
       HARGA INPUT
       ========================================== */
    .harga-input {
        font-family: 'Courier New', monospace !important;
        text-align: right !important;
        font-weight: 500 !important;
    }

    /* ==========================================
       BREADCRUMB
       ========================================== */
    .breadcrumb {
        font-size: 0.85rem !important;
    }

    /* ==========================================
       MODAL STYLING - KONSISTEN
       ========================================== */
    .modal-header {
        background: var(--primary-color) !important;
        border-bottom: none !important;
        padding: 0.6rem 0.75rem !important;
    }
    .modal-title {
        color: white !important;
        font-size: 1rem !important;
        font-weight: 600;
    }
    .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.8;
        font-size: 0.8rem !important;
    }
    .btn-close:hover {
        opacity: 1;
    }
    .modal-footer {
        padding: 0.6rem 0.75rem !important;
        border-top: none !important;
    }
    .modal-body {
        padding: 0.75rem !important;
    }
    .modal-content {
        border: none !important;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    }

    /* MODAL HAPUS - OVERRIDE HEADER */
    .modal-header[style*="background: var(--danger)"] {
        background: var(--danger) !important;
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
       RESPONSIVE
       ========================================== */
    @media (max-width: 768px) {
        .container-fluid {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }

        * { font-size: 0.9rem !important; }
        h1, h2, h3, h4, h5, h6 { font-size: 0.95rem !important; }
        .fs-5 { font-size: 1rem !important; }

        .btn-sm {
            font-size: 0.75rem !important;
            padding: 0.2rem 0.4rem !important;
        }

        .d-flex.gap-2, .d-flex.gap-3 {
            gap: 0.25rem !important;
        }

        .stats-icon-circle {
            width: 35px;
            height: 35px;
        }
        .stats-icon-circle i {
            font-size: 1rem !important;
        }

        .table th, .table td {
            padding: 0.4rem !important;
        }

        .btn-action span {
            display: none;
        }
        .btn-action i {
            margin-right: 0 !important;
        }

        .d-flex.flex-wrap .btn {
            flex: 1 0 100%;
            margin-bottom: 0.25rem;
        }
    }

    @media (max-width: 576px) {
        .modal-dialog {
            margin: 0.5rem !important;
        }
        .modal-dialog.modal-sm {
            margin: 0.5rem auto !important;
            max-width: 300px;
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

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h4 class="mb-0 fw-semibold" style="font-size: 1rem;">
                Master Wilayah & Biaya
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('master.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Master Wilayah</li>
                </ol>
            </nav>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="row g-1 mb-3">
        <div class="col-6 col-md-2">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-tags"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Kategori</small>
                            <span class="fw-semibold fs-5">{{ $allKategoris->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Wilayah</small>
                            <span class="fw-semibold fs-5">{{ \App\Models\Wilayah::count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-node-plus"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Beranak</small>
                            <span class="fw-semibold fs-5">{{ \App\Models\WilayahBeranak::count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Dealer</small>
                            <span class="fw-semibold fs-5">{{ $dealers->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-cash"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Biaya Dealer</small>
                            <span class="fw-semibold fs-5">{{ \App\Models\WilayahBiayaDealer::count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-tag"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">ADM Global</small>
                            <span class="fw-semibold fs-5">{{ \App\Models\WilayahBiayaKategori::count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card border-0 mb-3">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('master.wilayahs.index') }}" id="filterForm">
                <div class="row g-1 align-items-end">
                    {{-- SEARCH --}}
                    <div class="col-md-4">
                        <label class="form-label mb-0">Cari Data</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="searchInput" name="search"
                                   class="form-control"
                                   placeholder="Kategori / Wilayah / Dealer"
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- FILTER KATEGORI --}}
                    <div class="col-md-2">
                        <label class="form-label mb-0">Kategori</label>
                        <select name="kategori_filter" class="form-select">
                            <option value="">Semua</option>
                            @foreach($allKategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ request('kategori_filter') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER WILAYAH --}}
                    <div class="col-md-2">
                        <label class="form-label mb-0">Wilayah</label>
                        <select name="wilayah_filter" class="form-select">
                            <option value="">Semua</option>
                            @foreach($allWilayahs as $wilayah)
                                <option value="{{ $wilayah->id }}"
                                    {{ request('wilayah_filter') == $wilayah->id ? 'selected' : '' }}>
                                    {{ $wilayah->nama_wilayah }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- FILTER DEALER --}}
                    <div class="col-md-2">
                        <label class="form-label mb-0">Dealer</label>
                        <select name="dealer_filter" class="form-select">
                            <option value="">Semua</option>
                            @foreach($dealers as $dealer)
                                <option value="{{ $dealer->id }}"
                                    {{ request('dealer_filter') == $dealer->id ? 'selected' : '' }}>
                                    {{ $dealer->nama_dealer }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="col-md-2">
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            @if(request()->hasAny(['search', 'kategori_filter', 'wilayah_filter', 'dealer_filter']))
                                <a href="{{ route('master.wilayahs.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
        <div class="alert-icon-circle me-2">
            <i class="bi bi-check-circle-fill text-success"></i>
        </div>
        <div class="flex-grow-1">
            {{ session('success') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
        <div class="alert-icon-circle me-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i>
        </div>
        <div class="flex-grow-1">
            {{ session('error') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ACTION BUTTONS --}}
    <div class="card border-0 mb-3">
        <div class="card-body p-2">
            <div class="d-flex flex-wrap gap-1 justify-content-center">
                <button class="btn btn-sm btn-primary d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
                    <i class="bi bi-plus-circle"></i> Kategori
                </button>
                <button class="btn btn-sm btn-success d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#tambahWilayahModal">
                    <i class="bi bi-geo-alt"></i> Wilayah
                </button>
                <button class="btn btn-sm btn-info d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#tambahBeranakModalGlobal">
                    <i class="bi bi-node-plus"></i> Beranak
                </button>
                <button class="btn btn-sm btn-warning d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#tambahBiayaKategoriModalGlobal">
                    <i class="bi bi-tag"></i> ADM Global
                </button>
                <button class="btn btn-sm btn-danger d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#tambahBiayaDealerModalGlobal">
                    <i class="bi bi-cash"></i> Biaya Dealer
                </button>
            </div>
        </div>
    </div>

    {{-- MAIN TABLE --}}
    <div class="card border-0">
        <div class="card-body p-0">
            @if($kategoris->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Kategori</th>
                                <th>Wilayah</th>
                                <th class="text-center">Kode BPKB</th>
                                <th>Dealer</th>
                                <th>Biaya</th>
                                <th class="text-end">ADM Global</th>
                                <th class="text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $counter = ($kategoris->currentPage() - 1) * $kategoris->perPage() + 1; @endphp
                            @foreach($kategoris as $kategori)
                                @foreach($kategori->wilayahs as $wilayah)
                                    @if($wilayah->wilayahBiayaDealers->count() > 0)
                                        @foreach($wilayah->wilayahBiayaDealers as $biayaDealer)
                                            <tr>
                                                <td class="text-center text-secondary">{{ $counter++ }}</td>
                                                <td>
                                                    <span class="fw-semibold">{{ $kategori->nama_kategori }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <span>{{ $wilayah->nama_wilayah }}</span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if($wilayah->kode_bpkb)
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $wilayah->kode_bpkb }}</span>
                                                    @else
                                                        <span class="text-secondary">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-info bg-opacity-10 text-info">{{ $biayaDealer->dealer->nama_dealer }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <div>
                                                            <small class="text-secondary d-block">ADM</small>
                                                            <span class="fw-semibold">Rp {{ number_format($biayaDealer->adm, 0, ',', '.') }}</span>
                                                        </div>
                                                        <div>
                                                            <small class="text-secondary d-block">JASA</small>
                                                            <span class="fw-semibold">Rp {{ number_format($biayaDealer->jasa, 0, ',', '.') }}</span>
                                                        </div>
                                                        <div>
                                                            <small class="text-secondary d-block">STCK</small>
                                                            <span class="fw-semibold">Rp {{ number_format($biayaDealer->stck, 0, ',', '.') }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    @if($wilayah->wilayahBiayaKategoris->count() > 0)
                                                        @php
                                                            $globalAdm = $wilayah->wilayahBiayaKategoris->first()->adm;
                                                        @endphp
                                                        <span class="fw-semibold">Rp {{ number_format($globalAdm, 0, ',', '.') }}</span>
                                                        @if($wilayah->wilayahBiayaKategoris->first()->wilayahBeranak)
                                                            <small class="text-secondary d-block">
                                                                {{ $wilayah->wilayahBiayaKategoris->first()->wilayahBeranak->nama_wilayah_beranak }}
                                                            </small>
                                                        @endif
                                                    @else
                                                        <span class="text-secondary">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn-action"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#detailWilayahModal{{ $wilayah->id }}"
                                                            title="Detail">
                                                        <i class="bi bi-eye"></i>
                                                        <span>Detail</span>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td class="text-center text-secondary">{{ $counter++ }}</td>
                                            <td>
                                                <span class="fw-semibold">{{ $kategori->nama_kategori }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-1">
                                                    <span>{{ $wilayah->nama_wilayah }}</span>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                @if($wilayah->kode_bpkb)
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $wilayah->kode_bpkb }}</span>
                                                @else
                                                    <span class="text-secondary">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-secondary">-</span>
                                            </td>
                                            <td>
                                                <span class="text-secondary">-</span>
                                            </td>
                                            <td class="text-end">
                                                @if($wilayah->wilayahBiayaKategoris->count() > 0)
                                                    <span class="fw-semibold">Rp {{ number_format($wilayah->wilayahBiayaKategoris->first()->adm, 0, ',', '.') }}</span>
                                                @else
                                                    <span class="text-secondary">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <button class="btn-action"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#detailWilayahModal{{ $wilayah->id }}"
                                                        title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                    <span>Detail</span>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if($kategoris->hasPages())
                <div class="card-footer">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <small class="text-secondary mb-2 mb-md-0">
                            Menampilkan {{ $kategoris->firstItem() }} - {{ $kategoris->lastItem() }} dari {{ $kategoris->total() }} data
                        </small>
                        <div>
                            {{ $kategoris->withQueryString()->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
                @endif
            @else
                {{-- EMPTY STATE --}}
                <div class="text-center py-4">
                    <i class="bi bi-geo-alt fs-1 text-secondary"></i>
                    <h6 class="mt-2 mb-1">Belum ada data wilayah</h6>
                    <p class="text-secondary mb-3" style="font-size: 0.85rem;">
                        @if(request()->hasAny(['search', 'kategori_filter', 'wilayah_filter', 'dealer_filter']))
                            Data tidak ditemukan dengan filter saat ini
                        @else
                            Mulai dengan menambahkan kategori baru
                        @endif
                    </p>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
                        <i class="bi bi-plus-circle"></i> Tambah Kategori
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ========== MODAL-MODAL ========== --}}

{{-- MODAL TAMBAH KATEGORI --}}
<div class="modal fade" id="tambahKategoriModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0">
            <form action="{{ route('master.wilayahs.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kategori
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="modal-icon-circle mx-auto">
                            <i class="bi bi-plus-circle"></i>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" class="form-control"
                               placeholder="Contoh: Kota, Kabupaten, Provinsi" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH WILAYAH --}}
<div class="modal fade" id="tambahWilayahModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0">
            <form action="{{ route('master.wilayahs.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-geo-alt me-2"></i>Tambah Wilayah
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="modal-icon-circle mx-auto">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($allKategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Wilayah <span class="text-danger">*</span></label>
                        <input type="text" name="nama_wilayah" class="form-control"
                               placeholder="Contoh: Bandung, Jakarta, Surabaya" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Kode BPKB</label>
                        <input type="text" name="kode_bpkb" maxlength="2"
                               class="form-control text-uppercase"
                               placeholder="Contoh: W"
                               oninput="this.value = this.value.toUpperCase()">
                        <small class="text-secondary d-block mt-1">Kode wilayah BPKB (contoh: W, B, N)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Wilayah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH BERANAK GLOBAL --}}
<div class="modal fade" id="tambahBeranakModalGlobal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0">
            <form action="{{ route('master.wilayahs.beranak.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-node-plus me-2"></i>Tambah Wilayah Beranak
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="modal-icon-circle mx-auto">
                            <i class="bi bi-node-plus"></i>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Wilayah Induk <span class="text-danger">*</span></label>
                        <select name="wilayah_id" class="form-select" required>
                            <option value="">-- Pilih Wilayah --</option>
                            @foreach($allKategoris as $kategori)
                                @foreach($kategori->wilayahs as $wilayah)
                                    <option value="{{ $wilayah->id }}">{{ $kategori->nama_kategori }} - {{ $wilayah->nama_wilayah }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Nama Wilayah Beranak <span class="text-danger">*</span></label>
                        <input type="text" name="nama_wilayah_beranak" class="form-control"
                               placeholder="Contoh: Kecamatan, Kelurahan" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-info">
                        <i class="bi bi-node-plus me-1"></i>Tambah Beranak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH ADM GLOBAL --}}
<div class="modal fade" id="tambahBiayaKategoriModalGlobal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0">
            <form action="{{ route('master.wilayahs.biaya.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-tag me-2"></i>Tambah ADM Global
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="modal-icon-circle mx-auto">
                            <i class="bi bi-tag"></i>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Wilayah <span class="text-danger">*</span></label>
                        <select name="wilayah_id" class="form-select" required>
                            <option value="">-- Pilih Wilayah --</option>
                            @foreach($allKategoris as $kategori)
                                @foreach($kategori->wilayahs as $wilayah)
                                    <option value="{{ $wilayah->id }}">{{ $kategori->nama_kategori }} - {{ $wilayah->nama_wilayah }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Wilayah Beranak (Opsional)</label>
                        <select name="wilayah_beranak_id" class="form-select">
                            <option value="">-- Tanpa Beranak --</option>
                            @foreach($allKategoris as $kategori)
                                @foreach($kategori->wilayahs as $wilayah)
                                    @foreach($wilayah->wilayahBeranaks as $beranak)
                                        <option value="{{ $beranak->id }}" data-wilayah="{{ $wilayah->id }}">
                                            {{ $kategori->nama_kategori }} - {{ $wilayah->nama_wilayah }} - {{ $beranak->nama_wilayah_beranak }}
                                        </option>
                                    @endforeach
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">ADM Global <span class="text-danger">*</span></label>
                        <input type="text" name="adm" class="form-control harga-input"
                               placeholder="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-warning">
                        <i class="bi bi-plus-circle me-1"></i>Tambah ADM
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH BIAYA DEALER GLOBAL --}}
<div class="modal fade" id="tambahBiayaDealerModalGlobal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0">
            <form action="{{ route('master.wilayahs.biaya.dealer.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-cash me-2"></i>Tambah Biaya Dealer
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="modal-icon-circle mx-auto">
                            <i class="bi bi-cash"></i>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Wilayah <span class="text-danger">*</span></label>
                        <select name="wilayah_id" class="form-select" required>
                            <option value="">-- Pilih Wilayah --</option>
                            @foreach($allKategoris as $kategori)
                                @foreach($kategori->wilayahs as $wilayah)
                                    <option value="{{ $wilayah->id }}">{{ $kategori->nama_kategori }} - {{ $wilayah->nama_wilayah }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Dealer <span class="text-danger">*</span></label>
                        <select name="dealer_id" class="form-select" required>
                            <option value="">-- Pilih Dealer --</option>
                            @foreach($dealers as $dealer)
                                <option value="{{ $dealer->id }}">{{ $dealer->nama_dealer }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-1">
                        <div class="col-4">
                            <label class="form-label">ADM <span class="text-danger">*</span></label>
                            <input type="text" name="adm" class="form-control harga-input"
                                   placeholder="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">JASA <span class="text-danger">*</span></label>
                            <input type="text" name="jasa" class="form-control harga-input"
                                   placeholder="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label">STCK <span class="text-danger">*</span></label>
                            <input type="text" name="stck" class="form-control harga-input"
                                   placeholder="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Biaya
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ========== MODAL DETAIL, EDIT, HAPUS ========== --}}
@foreach($kategoris as $kategori)
    @foreach($kategori->wilayahs as $wilayah)
        {{-- MODAL DETAIL WILAYAH --}}
        <div class="modal fade" id="detailWilayahModal{{ $wilayah->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-eye me-2"></i>Detail Wilayah
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        {{-- INFO UTAMA --}}
                        <div class="row g-1 mb-2">
                            <div class="col-md-6">
                                <div class="p-2 bg-light rounded">
                                    <small class="text-secondary d-block">Kategori</small>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">{{ $kategori->nama_kategori }}</span>
                                        <div class="d-flex gap-1">
                                            <button class="btn-action"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editKategoriModal{{ $kategori->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn-action text-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#hapusKategoriModal{{ $kategori->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 bg-light rounded">
                                    <small class="text-secondary d-block">Wilayah</small>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-semibold">{{ $wilayah->nama_wilayah }}</span>
                                            @if($wilayah->kode_bpkb)
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1">{{ $wilayah->kode_bpkb }}</span>
                                            @endif
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button class="btn-action"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editWilayahModal{{ $wilayah->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn-action text-danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#hapusWilayahModal{{ $wilayah->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- WILAYAH BERANAK --}}
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-semibold" style="font-size: 0.9rem;">Wilayah Beranak</h6>
                                <button class="btn-action text-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#tambahBeranakModal{{ $wilayah->id }}">
                                    <i class="bi bi-plus"></i> Tambah
                                </button>
                            </div>
                            @if($wilayah->wilayahBeranaks->count() > 0)
                                <div class="row g-1">
                                    @foreach($wilayah->wilayahBeranaks as $beranak)
                                        <div class="col-md-6">
                                            <div class="p-2 bg-light rounded">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-semibold">{{ $beranak->nama_wilayah_beranak }}</span>
                                                    <div class="d-flex gap-1">
                                                        <button class="btn-action"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editBeranakModal{{ $beranak->id }}">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn-action text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#hapusBeranakModal{{ $beranak->id }}">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-2 bg-light rounded">
                                    <small class="text-secondary">Belum ada wilayah beranak</small>
                                </div>
                            @endif
                        </div>

                        {{-- ADM GLOBAL --}}
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-semibold" style="font-size: 0.9rem;">ADM Global</h6>
                                <button class="btn-action text-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#tambahBiayaKategoriModal{{ $wilayah->id }}">
                                    <i class="bi bi-plus"></i> Tambah
                                </button>
                            </div>
                            @if($wilayah->wilayahBiayaKategoris->count() > 0)
                                <div class="row g-1">
                                    @foreach($wilayah->wilayahBiayaKategoris as $biayaKategori)
                                        <div class="col-md-6">
                                            <div class="p-2 bg-light rounded">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <span class="fw-semibold">Rp {{ number_format($biayaKategori->adm, 0, ',', '.') }}</span>
                                                        @if($biayaKategori->wilayahBeranak)
                                                            <small class="text-secondary d-block">{{ $biayaKategori->wilayahBeranak->nama_wilayah_beranak }}</small>
                                                        @endif
                                                    </div>
                                                    <div class="d-flex gap-1">
                                                        <button class="btn-action"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editBiayaKategoriModal{{ $biayaKategori->id }}">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn-action text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#hapusBiayaKategoriModal{{ $biayaKategori->id }}">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-2 bg-light rounded">
                                    <small class="text-secondary">Belum ada ADM global</small>
                                </div>
                            @endif
                        </div>

                        {{-- BIAYA DEALER --}}
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-semibold" style="font-size: 0.9rem;">Biaya Dealer</h6>
                                <button class="btn-action text-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#tambahBiayaDealerModal{{ $wilayah->id }}">
                                    <i class="bi bi-plus"></i> Tambah
                                </button>
                            </div>
                            @if($wilayah->wilayahBiayaDealers->count() > 0)
                                <div class="row g-1">
                                    @foreach($wilayah->wilayahBiayaDealers as $biayaDealer)
                                        <div class="col-md-6">
                                            <div class="p-2 bg-light rounded">
                                                <div class="mb-1">
                                                    <span class="badge bg-info bg-opacity-10 text-info">
                                                        <i class="bi bi-shop me-1"></i>{{ $biayaDealer->dealer->nama_dealer }}
                                                    </span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex gap-2">
                                                        <div>
                                                            <small class="text-secondary">ADM</small>
                                                            <span class="fw-semibold d-block">Rp {{ number_format($biayaDealer->adm, 0, ',', '.') }}</span>
                                                        </div>
                                                        <div>
                                                            <small class="text-secondary">JASA</small>
                                                            <span class="fw-semibold d-block">Rp {{ number_format($biayaDealer->jasa, 0, ',', '.') }}</span>
                                                        </div>
                                                        <div>
                                                            <small class="text-secondary">STCK</small>
                                                            <span class="fw-semibold d-block">Rp {{ number_format($biayaDealer->stck, 0, ',', '.') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex gap-1">
                                                        <button class="btn-action"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editBiayaDealerModal{{ $biayaDealer->id }}">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn-action text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#hapusBiayaDealerModal{{ $biayaDealer->id }}">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-2 bg-light rounded">
                                    <small class="text-secondary">Belum ada biaya dealer</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT WILAYAH --}}
        <div class="modal fade" id="editWilayahModal{{ $wilayah->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content border-0">
                    <form action="{{ route('master.wilayahs.update', $wilayah->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-pencil me-2"></i>Edit Wilayah
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <div class="modal-icon-circle mx-auto">
                                    <i class="bi bi-pencil"></i>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_id" class="form-select" required>
                                    @foreach($allKategoris as $kategoriOpt)
                                        <option value="{{ $kategoriOpt->id }}" {{ $wilayah->kategori_id == $kategoriOpt->id ? 'selected' : '' }}>
                                            {{ $kategoriOpt->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nama Wilayah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_wilayah" class="form-control"
                                       value="{{ $wilayah->nama_wilayah }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Kode BPKB</label>
                                <input type="text" name="kode_bpkb" maxlength="2"
                                       class="form-control text-uppercase"
                                       value="{{ $wilayah->kode_bpkb ?? '' }}"
                                       placeholder="Contoh: W"
                                       oninput="this.value = this.value.toUpperCase()">
                                <small class="text-secondary d-block mt-1">Kode wilayah BPKB</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Update Wilayah
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL HAPUS WILAYAH --}}
        <div class="modal fade" id="hapusWilayahModal{{ $wilayah->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0">
                    <div class="modal-header" style="background: var(--danger);">
                        <h5 class="modal-title text-white">
                            <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="modal-icon-circle mx-auto mb-2" style="background-color: rgba(161, 43, 43, 0.1) !important;">
                            <i class="bi bi-trash" style="color: var(--danger);"></i>
                        </div>
                        <p class="mb-1" style="font-size: 0.9rem;">Hapus wilayah ini?</p>
                        <div class="alert alert-warning py-1 px-2 mb-2" style="font-size: 0.8rem;">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Semua data terkait akan ikut terhapus.
                        </div>
                        <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                            <div><strong>Wilayah:</strong> {{ $wilayah->nama_wilayah }}</div>
                            <div><strong>Beranak:</strong> {{ $wilayah->wilayahBeranaks->count() }} data</div>
                            <div><strong>Biaya:</strong> {{ $wilayah->wilayahBiayaDealers->count() + $wilayah->wilayahBiayaKategoris->count() }} data</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('master.wilayah.delete', $wilayah->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash me-1"></i>Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL TAMBAH BERANAK --}}
        <div class="modal fade" id="tambahBeranakModal{{ $wilayah->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content border-0">
                    <form action="{{ route('master.wilayahs.beranak.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="wilayah_id" value="{{ $wilayah->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-node-plus me-2"></i>Tambah Wilayah Beranak
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <div class="modal-icon-circle mx-auto">
                                    <i class="bi bi-node-plus"></i>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Wilayah Induk</label>
                                <input type="text" class="form-control bg-light" value="{{ $wilayah->nama_wilayah }}" disabled readonly>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nama Wilayah Beranak <span class="text-danger">*</span></label>
                                <input type="text" name="nama_wilayah_beranak" class="form-control"
                                       placeholder="Contoh: Kecamatan, Kelurahan" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-info">
                                <i class="bi bi-node-plus me-1"></i>Tambah Beranak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL TAMBAH ADM GLOBAL --}}
        <div class="modal fade" id="tambahBiayaKategoriModal{{ $wilayah->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content border-0">
                    <form action="{{ route('master.wilayahs.biaya.kategori.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="wilayah_id" value="{{ $wilayah->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-tag me-2"></i>Tambah ADM Global
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <div class="modal-icon-circle mx-auto">
                                    <i class="bi bi-tag"></i>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Wilayah</label>
                                <input type="text" class="form-control bg-light" value="{{ $wilayah->nama_wilayah }}" disabled readonly>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Wilayah Beranak (Opsional)</label>
                                <select name="wilayah_beranak_id" class="form-select">
                                    <option value="">-- Tanpa Beranak --</option>
                                    @foreach($wilayah->wilayahBeranaks as $beranak)
                                        <option value="{{ $beranak->id }}">{{ $beranak->nama_wilayah_beranak }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">ADM Global <span class="text-danger">*</span></label>
                                <input type="text" name="adm" class="form-control harga-input"
                                       placeholder="0" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-warning">
                                <i class="bi bi-plus-circle me-1"></i>Tambah ADM
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL TAMBAH BIAYA DEALER --}}
        <div class="modal fade" id="tambahBiayaDealerModal{{ $wilayah->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-md">
                <div class="modal-content border-0">
                    <form action="{{ route('master.wilayahs.biaya.dealer.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="wilayah_id" value="{{ $wilayah->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="bi bi-cash me-2"></i>Tambah Biaya Dealer
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mb-3">
                                <div class="modal-icon-circle mx-auto">
                                    <i class="bi bi-cash"></i>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Wilayah</label>
                                <input type="text" class="form-control bg-light" value="{{ $wilayah->nama_wilayah }}" disabled readonly>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Dealer <span class="text-danger">*</span></label>
                                <select name="dealer_id" class="form-select" required>
                                    <option value="">-- Pilih Dealer --</option>
                                    @foreach($dealers as $dealer)
                                        @if(!$wilayah->wilayahBiayaDealers->contains('dealer_id', $dealer->id))
                                            <option value="{{ $dealer->id }}">{{ $dealer->nama_dealer }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-1">
                                <div class="col-4">
                                    <label class="form-label">ADM <span class="text-danger">*</span></label>
                                    <input type="text" name="adm" class="form-control harga-input"
                                           placeholder="0" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">JASA <span class="text-danger">*</span></label>
                                    <input type="text" name="jasa" class="form-control harga-input"
                                           placeholder="0" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">STCK <span class="text-danger">*</span></label>
                                    <input type="text" name="stck" class="form-control harga-input"
                                           placeholder="0" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Biaya
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL EDIT BERANAK --}}
        @foreach($wilayah->wilayahBeranaks as $beranak)
            <div class="modal fade" id="editBeranakModal{{ $beranak->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-md">
                    <div class="modal-content border-0">
                        <form action="{{ route('master.wilayahs.beranak.update', $beranak->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-pencil me-2"></i>Edit Wilayah Beranak
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center mb-3">
                                    <div class="modal-icon-circle mx-auto">
                                        <i class="bi bi-pencil"></i>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Nama Wilayah Beranak <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_wilayah_beranak" class="form-control"
                                           value="{{ $beranak->nama_wilayah_beranak }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm btn-info">
                                    <i class="bi bi-check-circle me-1"></i>Update Beranak
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="hapusBeranakModal{{ $beranak->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0">
                        <div class="modal-header" style="background: var(--danger);">
                            <h5 class="modal-title text-white">
                                <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="modal-icon-circle mx-auto mb-2" style="background-color: rgba(161, 43, 43, 0.1) !important;">
                                <i class="bi bi-trash" style="color: var(--danger);"></i>
                            </div>
                            <p class="mb-1" style="font-size: 0.9rem;">Hapus wilayah beranak?</p>
                            <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                                <div><strong>Beranak:</strong> {{ $beranak->nama_wilayah_beranak }}</div>
                                <div><strong>Wilayah:</strong> {{ $wilayah->nama_wilayah }}</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('master.wilayahs.beranak.delete', $beranak->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash me-1"></i>Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- MODAL EDIT BIAYA KATEGORI --}}
        @foreach($wilayah->wilayahBiayaKategoris as $biayaKategori)
            <div class="modal fade" id="editBiayaKategoriModal{{ $biayaKategori->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-md">
                    <div class="modal-content border-0">
                        <form action="{{ route('master.wilayahs.biaya.kategori.update', $biayaKategori->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-pencil me-2"></i>Edit ADM Global
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center mb-3">
                                    <div class="modal-icon-circle mx-auto">
                                        <i class="bi bi-pencil"></i>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Wilayah</label>
                                    <input type="text" class="form-control bg-light" value="{{ $wilayah->nama_wilayah }}" disabled readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Wilayah Beranak</label>
                                    <input type="text" class="form-control bg-light"
                                           value="{{ $biayaKategori->wilayahBeranak ? $biayaKategori->wilayahBeranak->nama_wilayah_beranak : 'Tanpa Beranak' }}"
                                           disabled readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">ADM Global <span class="text-danger">*</span></label>
                                    <input type="text" name="adm" class="form-control harga-input"
                                           value="{{ number_format($biayaKategori->adm, 0, ',', '.') }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="bi bi-check-circle me-1"></i>Update ADM
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="hapusBiayaKategoriModal{{ $biayaKategori->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0">
                        <div class="modal-header" style="background: var(--danger);">
                            <h5 class="modal-title text-white">
                                <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="modal-icon-circle mx-auto mb-2" style="background-color: rgba(161, 43, 43, 0.1) !important;">
                                <i class="bi bi-trash" style="color: var(--danger);"></i>
                            </div>
                            <p class="mb-1" style="font-size: 0.9rem;">Hapus ADM global?</p>
                            <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                                <div><strong>Wilayah:</strong> {{ $wilayah->nama_wilayah }}</div>
                                @if($biayaKategori->wilayahBeranak)
                                    <div><strong>Beranak:</strong> {{ $biayaKategori->wilayahBeranak->nama_wilayah_beranak }}</div>
                                @endif
                                <div><strong>ADM:</strong> Rp {{ number_format($biayaKategori->adm, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('master.wilayahs.biaya.kategori.delete', $biayaKategori->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash me-1"></i>Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- MODAL EDIT BIAYA DEALER --}}
        @foreach($wilayah->wilayahBiayaDealers as $biayaDealer)
            <div class="modal fade" id="editBiayaDealerModal{{ $biayaDealer->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-md">
                    <div class="modal-content border-0">
                        <form action="{{ route('master.wilayahs.biaya.dealer.update', $biayaDealer->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="bi bi-pencil me-2"></i>Edit Biaya Dealer
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center mb-3">
                                    <div class="modal-icon-circle mx-auto">
                                        <i class="bi bi-pencil"></i>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Wilayah</label>
                                    <input type="text" class="form-control bg-light" value="{{ $wilayah->nama_wilayah }}" disabled readonly>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Dealer</label>
                                    <input type="text" class="form-control bg-light" value="{{ $biayaDealer->dealer->nama_dealer }}" disabled readonly>
                                </div>
                                <div class="row g-1">
                                    <div class="col-4">
                                        <label class="form-label">ADM <span class="text-danger">*</span></label>
                                        <input type="text" name="adm" class="form-control harga-input"
                                               value="{{ number_format($biayaDealer->adm, 0, ',', '.') }}" required>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label">JASA <span class="text-danger">*</span></label>
                                        <input type="text" name="jasa" class="form-control harga-input"
                                               value="{{ number_format($biayaDealer->jasa, 0, ',', '.') }}" required>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label">STCK <span class="text-danger">*</span></label>
                                        <input type="text" name="stck" class="form-control harga-input"
                                               value="{{ number_format($biayaDealer->stck, 0, ',', '.') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-check-circle me-1"></i>Update Biaya
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="hapusBiayaDealerModal{{ $biayaDealer->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0">
                        <div class="modal-header" style="background: var(--danger);">
                            <h5 class="modal-title text-white">
                                <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="modal-icon-circle mx-auto mb-2" style="background-color: rgba(161, 43, 43, 0.1) !important;">
                                <i class="bi bi-trash" style="color: var(--danger);"></i>
                            </div>
                            <p class="mb-1" style="font-size: 0.9rem;">Hapus biaya dealer?</p>
                            <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                                <div><strong>Dealer:</strong> {{ $biayaDealer->dealer->nama_dealer }}</div>
                                <div><strong>Wilayah:</strong> {{ $wilayah->nama_wilayah }}</div>
                                <div><strong>ADM:</strong> Rp {{ number_format($biayaDealer->adm, 0, ',', '.') }}</div>
                                <div><strong>JASA:</strong> Rp {{ number_format($biayaDealer->jasa, 0, ',', '.') }}</div>
                                <div><strong>STCK:</strong> Rp {{ number_format($biayaDealer->stck, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('master.wilayahs.biaya.dealer.delete', $biayaDealer->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash me-1"></i>Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    {{-- MODAL EDIT KATEGORI --}}
    <div class="modal fade" id="editKategoriModal{{ $kategori->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content border-0">
                <form action="{{ route('master.wilayahs.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-pencil me-2"></i>Edit Kategori
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center mb-3">
                            <div class="modal-icon-circle mx-auto">
                                <i class="bi bi-pencil"></i>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kategori" class="form-control"
                                   value="{{ $kategori->nama_kategori }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Update Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL HAPUS KATEGORI --}}
    <div class="modal fade" id="hapusKategoriModal{{ $kategori->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0">
                <div class="modal-header" style="background: var(--danger);">
                    <h5 class="modal-title text-white">
                        <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="modal-icon-circle mx-auto mb-2" style="background-color: rgba(161, 43, 43, 0.1) !important;">
                        <i class="bi bi-trash" style="color: var(--danger);"></i>
                    </div>
                    <p class="mb-1" style="font-size: 0.9rem;">Hapus kategori ini?</p>
                    <div class="alert alert-warning py-1 px-2 mb-2" style="font-size: 0.8rem;">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Semua wilayah & data terkait akan ikut terhapus.
                    </div>
                    <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                        <div><strong>Kategori:</strong> {{ $kategori->nama_kategori }}</div>
                        <div><strong>Wilayah:</strong> {{ $kategori->wilayahs_count ?? $kategori->wilayahs->count() }} data</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('master.wilayahs.kategori.delete', $kategori->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Format Rupiah untuk input harga
        function formatRupiah(angka) {
            let numberString = angka.replace(/[^\d]/g, '');
            if (numberString === '') return '';
            return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // Bind harga input
        document.querySelectorAll('.harga-input').forEach(input => {
            if (input.value) {
                input.value = formatRupiah(input.value);
            }

            input.addEventListener('input', function() {
                let raw = input.value.replace(/[^\d]/g, '');
                input.value = formatRupiah(raw);
            });

            input.addEventListener('focus', function() {
                this.select();
            });
        });

        // Auto-submit filter on change
        document.querySelectorAll('select[name="kategori_filter"], select[name="wilayah_filter"], select[name="dealer_filter"]').forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });

        // Debounce untuk search input
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 500);
            });
        }

        // Auto-focus modal inputs
        document.addEventListener('shown.bs.modal', function(event) {
            const modal = event.target;
            const input = modal.querySelector('input[type="text"]:not([disabled]):not([readonly]), select');
            if (input) {
                setTimeout(() => input.focus(), 100);
            }
        });
    });
</script>
@endpush

@endsection
