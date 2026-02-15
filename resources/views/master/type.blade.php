@extends('layouts.app')

@section('title', 'Kelola Type')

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
       TYPE ICON CIRCLE
       ========================================== */
    .type-icon-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 1;
        background-color: rgba(75, 85, 99, 0.1) !important;
        flex-shrink: 0;
    }
    .type-icon-circle i {
        font-size: 1rem !important;
        color: var(--secondary-color) !important;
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
       PAJAK BADGE - FIX PUDAR
       ========================================== */
    .pajak-badge {
        background-color: rgba(14, 124, 74, 0.1) !important;
        color: var(--success) !important;
        border: 1px solid rgba(14, 124, 74, 0.2) !important;
        font-size: 0.8rem !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 0.25rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .pajak-badge i {
        color: var(--success) !important;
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

        .type-icon-circle {
            width: 28px;
            height: 28px;
        }
        .type-icon-circle i {
            font-size: 0.9rem !important;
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
                Manajemen Type Kendaraan
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('master.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Manajemen Type</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-sm btn-primary d-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#tambahType">
            <i class="bi bi-plus-circle"></i>
            <span class="d-none d-sm-inline">Tambah Type</span>
        </button>
    </div>

    {{-- STATS CARD --}}
    <div class="row g-1 mb-3">
        <div class="col-md-4">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-bicycle"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Total Type</small>
                            <span class="fw-semibold fs-5">{{ $types->total() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card border-0 mb-3">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('master.types.index') }}" id="filterForm">
                <div class="row g-1 align-items-end">
                    {{-- SEARCH --}}
                    <div class="col-md-4">
                        <label class="form-label mb-0">Cari Type</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                   id="searchInput"
                                   name="search"
                                   class="form-control"
                                   placeholder="Ketik nama type..."
                                   value="{{ request('search') }}">
                            @if(request('search'))
                            <button type="button" id="clearSearch" class="btn btn-outline-secondary">
                                <i class="bi bi-x"></i>
                            </button>
                            @endif
                        </div>
                    </div>

                    {{-- FILTER MERK --}}
                    <div class="col-md-4">
                        <label class="form-label mb-0">Filter Merk</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-tag"></i>
                            </span>
                            <select name="merk" id="merkFilter" class="form-select">
                                <option value="">Semua Merk</option>
                                @foreach($merks as $merk)
                                    <option value="{{ $merk->id }}"
                                        {{ request('merk') == $merk->id ? 'selected' : '' }}>
                                        {{ $merk->nama_merk }}
                                    </option>
                                @endforeach
                            </select>
                            @if(request('merk'))
                            <button type="button" id="clearMerk" class="btn btn-outline-secondary">
                                <i class="bi bi-x"></i>
                            </button>
                            @endif
                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="col-md-4">
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            @if(request()->hasAny(['search', 'merk']))
                                <a href="{{ route('master.types.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i> Reset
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

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
        <div class="alert-icon-circle me-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i>
        </div>
        <div class="flex-grow-1">
            {{ $errors->first() }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- TABLE --}}
    <div class="card border-0">
        <div class="card-body p-0">
            @if($types->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No.</th>
                                <th>Merk</th>
                                <th>Dealer</th>
                                <th>Nama Type</th>
                                <th>Pajak Normal</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($types as $type)
                            <tr>
                                <td class="text-center text-secondary">{{ $loop->iteration + (($types->currentPage() - 1) * $types->perPage()) }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="type-icon-circle">
                                            <i class="bi bi-tag"></i>
                                        </div>
                                        <span class="fw-semibold">{{ $type->merk->nama_merk }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($type->dealer)
                                        <span class="badge bg-info bg-opacity-10 text-info">{{ $type->dealer->nama_dealer }}</span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                            <i class="bi bi-globe me-1"></i>Umum
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $type->nama_type }}</span>
                                </td>
                                <td>
                                    <span class="pajak-badge">
                                        <i class="bi bi-cash-stack me-1"></i>
                                        Rp {{ number_format($type->pajak_normal, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <button class="btn-action"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editType{{ $type->id }}"
                                                title="Edit">
                                            <i class="bi bi-pencil"></i>
                                            <span>Edit</span>
                                        </button>

                                        <button class="btn-action text-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#hapusType{{ $type->id }}"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if($types->hasPages())
                <div class="card-footer">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <small class="text-secondary mb-2 mb-md-0">
                            Menampilkan {{ $types->firstItem() }} - {{ $types->lastItem() }} dari {{ $types->total() }} data
                        </small>
                        <div>
                            {{ $types->withQueryString()->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
                @endif
            @else
                {{-- EMPTY STATE --}}
                <div class="text-center py-4">
                    <i class="bi bi-bicycle fs-1 text-secondary"></i>
                    <h6 class="mt-2 mb-1">Belum ada type kendaraan</h6>
                    <p class="text-secondary mb-3" style="font-size: 0.85rem;">
                        @if(request()->hasAny(['search', 'merk']))
                            Data tidak ditemukan dengan filter saat ini
                        @else
                            Mulai dengan menambahkan type baru
                        @endif
                    </p>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#tambahType">
                        <i class="bi bi-plus-circle"></i> Tambah Type
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahType" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form class="modal-content border-0"
              method="POST"
              action="{{ route('master.types.store') }}">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Type Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="modal-icon-circle mx-auto">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label">Merk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-tag"></i>
                            </span>
                            <select name="merk_id" class="form-select" required>
                                <option value="">-- Pilih Merk --</option>
                                @foreach($merks as $merk)
                                    <option value="{{ $merk->id }}" {{ old('merk_id') == $merk->id ? 'selected' : '' }}>{{ $merk->nama_merk }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Dealer</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-building"></i>
                            </span>
                            <select name="dealer_id" class="form-select">
                                <option value="">Umum (Tanpa Dealer)</option>
                                @foreach($dealers as $dealer)
                                    <option value="{{ $dealer->id }}" {{ old('dealer_id') == $dealer->id ? 'selected' : '' }}>{{ $dealer->nama_dealer }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Nama Type <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-card-text"></i>
                            </span>
                            <input type="text" name="nama_type"
                                   class="form-control"
                                   placeholder="Contoh: BEAT, VARIO, SCOOPY"
                                   value="{{ old('nama_type') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Pajak Normal <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-cash"></i>
                            </span>
                            <input type="text"
                                   name="pajak_normal_formatted"
                                   id="pajakNormalTambah"
                                   class="form-control pajak-input"
                                   placeholder="Contoh: 125000"
                                   value="{{ old('pajak_normal') ? number_format(old('pajak_normal'), 0, ',', '.') : '' }}"
                                   required
                                   style="text-align: right;">
                            <input type="hidden"
                                   name="pajak_normal"
                                   id="pajakNormalTambahHidden"
                                   value="{{ old('pajak_normal') }}">
                        </div>
                        <small class="text-secondary d-block mt-1">Masukkan angka, contoh: 125000</small>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Type
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT UNTUK SETIAP TYPE --}}
@foreach($types as $type)
<div class="modal fade" id="editType{{ $type->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form class="modal-content border-0"
              method="POST"
              action="{{ route('master.types.update', $type->id) }}">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>Edit Type
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="modal-icon-circle mx-auto">
                        <i class="bi bi-bicycle"></i>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label">Merk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-tag"></i>
                            </span>
                            <select name="merk_id" class="form-select" required>
                                @foreach($merks as $merk)
                                    <option value="{{ $merk->id }}"
                                        {{ $type->merk_id == $merk->id ? 'selected' : '' }}>
                                        {{ $merk->nama_merk }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Dealer</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-building"></i>
                            </span>
                            <select name="dealer_id" class="form-select">
                                <option value="">Umum (Tanpa Dealer)</option>
                                @foreach($dealers as $dealer)
                                    <option value="{{ $dealer->id }}"
                                        {{ $type->dealer_id == $dealer->id ? 'selected' : '' }}>
                                        {{ $dealer->nama_dealer }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Nama Type <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-card-text"></i>
                            </span>
                            <input type="text" name="nama_type"
                                   class="form-control"
                                   value="{{ $type->nama_type }}" required>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Pajak Normal <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-cash"></i>
                            </span>
                            <input type="text"
                                   name="pajak_normal_formatted"
                                   id="pajakNormalEdit{{ $type->id }}"
                                   class="form-control pajak-input"
                                   value="{{ number_format($type->pajak_normal, 0, ',', '.') }}"
                                   required
                                   style="text-align: right;">
                            <input type="hidden"
                                   name="pajak_normal"
                                   id="pajakNormalEditHidden{{ $type->id }}"
                                   value="{{ $type->pajak_normal }}">
                        </div>
                        <small class="text-secondary d-block mt-1">Masukkan angka, contoh: 125000</small>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Update Type
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS UNTUK SETIAP TYPE --}}
<div class="modal fade" id="hapusType{{ $type->id }}" tabindex="-1">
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
                <p class="mb-1" style="font-size: 0.9rem;">Apakah Anda yakin ingin menghapus type ini?</p>
                <div class="alert alert-warning py-1 px-2 mb-2" style="font-size: 0.8rem;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Data yang dihapus tidak dapat dikembalikan.
                </div>

                <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                    <div class="mb-1"><strong>Merk:</strong> {{ $type->merk->nama_merk }}</div>
                    <div class="mb-1"><strong>Type:</strong> {{ $type->nama_type }}</div>
                    @if($type->dealer)
                    <div><strong>Dealer:</strong> {{ $type->dealer->nama_dealer }}</div>
                    @endif
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('master.types.delete', $type->id) }}" method="POST" class="d-inline">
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
        // Auto focus modal input
        const tambahModal = document.getElementById('tambahType');
        if (tambahModal) {
            tambahModal.addEventListener('shown.bs.modal', function() {
                this.querySelector('select[name="merk_id"]').focus();
            });
        }

        // Clear filter buttons
        const clearSearch = document.getElementById('clearSearch');
        if (clearSearch) {
            clearSearch.addEventListener('click', function() {
                document.getElementById('searchInput').value = '';
                document.getElementById('filterForm').submit();
            });
        }

        const clearMerk = document.getElementById('clearMerk');
        if (clearMerk) {
            clearMerk.addEventListener('click', function() {
                document.getElementById('merkFilter').value = '';
                document.getElementById('filterForm').submit();
            });
        }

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

            // Enter key submit
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('filterForm').submit();
                }
            });
        }

        // Auto submit untuk merk filter
        const merkFilter = document.getElementById('merkFilter');
        if (merkFilter) {
            merkFilter.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        }

        // Format Rupiah untuk input pajak
        function formatRupiah(angka) {
            let numberString = angka.replace(/[^\d]/g, '');
            if (numberString === '') return '';
            return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function bindPajakInput(input) {
            const wrapper = input.closest('.input-group');
            const hiddenInput = wrapper.querySelector('input[type="hidden"]');

            if (input.value) {
                let clean = input.value.replace(/[^\d]/g, '');
                input.value = formatRupiah(clean);
                if (hiddenInput) hiddenInput.value = clean;
            }

            input.addEventListener('input', function() {
                let raw = input.value.replace(/[^\d]/g, '');
                input.value = formatRupiah(raw);
                if (hiddenInput) hiddenInput.value = raw;
            });
        }

        // Bind semua input pajak
        document.querySelectorAll('.pajak-input').forEach(input => {
            bindPajakInput(input);
        });
    });
</script>
@endpush

@endsection
