@extends('layouts.app')

@section('title', 'User Management')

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
    }
    .form-label {
        font-size: 0.85rem !important;
        margin-bottom: 0.15rem !important;
        font-weight: 500;
    }
    .input-group-text {
        font-size: 0.8rem !important;
        padding: 0.3rem 0.5rem !important;
        background-color: var(--light) !important;
        border: 1px solid #e5e7eb !important;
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

    /* STATS ICON CIRCLE - FIX WARNA */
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
    .stats-icon-circle i.text-success {
        color: var(--success) !important;
    }
    .stats-icon-circle i.text-info {
        color: var(--info) !important;
    }
    .stats-icon-circle i.text-warning {
        color: var(--warning) !important;
    }

    /* USER AVATAR CIRCLE */
    .user-avatar-circle {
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
    .user-avatar-circle i {
        font-size: 0.95rem !important;
        color: var(--secondary-color) !important;
    }

    /* MODAL ICON CIRCLE */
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

    /* ACTION BUTTONS - OUTLINE STYLE */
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

    /* TABLE */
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

    /* ALERT */
    .alert {
        padding: 0.5rem 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.9rem !important;
        border: none !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .alert-success {
        border-left: 3px solid var(--success) !important;
    }
    .alert-danger {
        border-left: 3px solid var(--danger) !important;
    }
    .alert-warning {
        border-left: 3px solid var(--warning) !important;
    }
    .alert-info {
        border-left: 3px solid var(--info) !important;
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
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    /* BREADCRUMB */
    .breadcrumb {
        font-size: 0.85rem !important;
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

        .user-avatar-circle {
            width: 28px;
            height: 28px;
        }
        .user-avatar-circle i {
            font-size: 0.85rem !important;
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
                Manajemen User
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('master.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Manajemen User</li>
                </ol>
            </nav>
        </div>
        <button class="btn btn-sm btn-primary d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#createUser">
            <i class="bi bi-plus-circle"></i>
            <span class="d-none d-sm-inline">Tambah User</span>
        </button>
    </div>

    {{-- STATS CARDS --}}
    <div class="row g-1 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Total Users</small>
                            <span class="fw-semibold fs-5">{{ $users->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-person-check-fill text-success"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Aktif</small>
                            <span class="fw-semibold fs-5">{{ $users->where('status', 'aktif')->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-shield-fill-check text-info"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Admin</small>
                            <span class="fw-semibold fs-5">{{ $users->where('role', 'admin')->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stats-icon-circle">
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <div>
                            <small class="text-secondary d-block">Master</small>
                            <span class="fw-semibold fs-5">{{ $users->where('role', 'master')->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No.</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="text-center text-secondary">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-circle">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold">{{ $user->name }}</span>
                                        <small class="text-secondary d-block">ID: {{ $user->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <code style="font-size: 0.8rem;">{{ $user->username }}</code>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    <i class="bi bi-{{ $user->role == 'master' ? 'star-fill' : 'shield-fill' }} me-1"></i>
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if($user->status == 'aktif')
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Aktif
                                </span>
                                @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                    <i class="bi bi-x-circle-fill me-1"></i>
                                    Nonaktif
                                </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn-action"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editUser{{ $user->id }}"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                        <span>Edit</span>
                                    </button>

                                    <button class="btn-action text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusUser{{ $user->id }}"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-center py-2">
                                    <i class="bi bi-people fs-1 text-secondary"></i>
                                    <h6 class="mt-2 mb-1">Belum ada user</h6>
                                    <p class="text-secondary mb-3" style="font-size: 0.85rem;">Mulai dengan menambahkan user baru</p>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createUser">
                                        <i class="bi bi-plus-circle"></i> Tambah User
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="createUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form action="{{ route('master.users.store') }}"
              method="POST" class="modal-content border-0">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus me-2"></i>Tambah User Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-3">
                    <div class="modal-icon-circle mx-auto">
                        <i class="bi bi-person-plus"></i>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="name" class="form-control" required placeholder="Masukkan nama lengkap">
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-at"></i>
                            </span>
                            <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                        </div>
                        <small class="text-secondary d-block mt-1">Digunakan untuk login sistem</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                            <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword(this)">
                                <i class="bi bi-eye-slash"></i>
                            </span>
                        </div>
                        <small class="text-secondary d-block mt-1">Minimal 6 karakter</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-shield"></i>
                            </span>
                            <select name="role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="master">Master</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-circle-fill"></i>
                            </span>
                            <select name="status" class="form-select">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT UNTUK SETIAP USER --}}
@foreach($users as $user)
<div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0">
            <form action="{{ route('master.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-person-gear me-2"></i>Edit User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="modal-icon-circle mx-auto">
                            <i class="bi bi-person-gear"></i>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="name"
                                       class="form-control"
                                       value="{{ $user->name }}"
                                       required>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-at"></i>
                                </span>
                                <input type="text"
                                       class="form-control bg-light"
                                       value="{{ $user->username }}"
                                       disabled>
                            </div>
                            <small class="text-secondary d-block mt-1">Username tidak dapat diubah</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" name="password"
                                       class="form-control"
                                       placeholder="Kosongkan jika tidak diubah">
                                <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword(this)">
                                    <i class="bi bi-eye-slash"></i>
                                </span>
                            </div>
                            <small class="text-secondary d-block mt-1">Minimal 6 karakter jika diisi</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-shield"></i>
                                </span>
                                <select name="role" class="form-select">
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="master" {{ $user->role == 'master' ? 'selected' : '' }}>Master</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-circle-fill"></i>
                                </span>
                                <select name="status" class="form-select">
                                    <option value="aktif" {{ $user->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $user->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL HAPUS USER --}}
<div class="modal fade" id="hapusUser{{ $user->id }}" tabindex="-1">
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
                <p class="mb-1" style="font-size: 0.9rem;">Hapus user ini?</p>
                <div class="alert alert-warning py-1 px-2 mb-2" style="font-size: 0.8rem;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Data yang dihapus tidak dapat dikembalikan.
                </div>

                <div class="bg-light p-2 rounded text-start" style="font-size: 0.85rem;">
                    <div class="mb-1"><strong>Nama:</strong> {{ $user->name }}</div>
                    <div class="mb-1"><strong>Username:</strong> {{ $user->username }}</div>
                    <div class="mb-1">
                        <strong>Role:</strong>
                        <span class="badge bg-primary bg-opacity-10 text-primary ms-1">{{ strtoupper($user->role) }}</span>
                    </div>
                    <div>
                        <strong>Status:</strong>
                        @if($user->status == 'aktif')
                        <span class="badge bg-success bg-opacity-10 text-success ms-1">{{ ucfirst($user->status) }}</span>
                        @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1">{{ ucfirst($user->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('master.users.delete', $user->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash me-1"></i>
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

@push('scripts')
<script>
    function togglePassword(element) {
        const input = element.closest('.input-group').querySelector('input');
        const icon = element.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Auto focus modal input
        const createModal = document.getElementById('createUser');
        if (createModal) {
            createModal.addEventListener('shown.bs.modal', function() {
                this.querySelector('input[name="name"]').focus();
            });
        }

        // Auto focus modal edit
        document.querySelectorAll('[id^="editUser"]').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                this.querySelector('input[name="name"]')?.focus();
            });
        });
    });
</script>
@endpush

@endsection
