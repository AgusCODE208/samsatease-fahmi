@extends('layouts.app')

@section('title', 'Pengaturan Profil')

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
    .input-group .btn-outline-secondary {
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

    /* ==========================================
       AVATAR STYLING - FIX WARNA
       ========================================== */
    .avatar-initials {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.75rem;
        background: var(--primary-color) !important;
        color: white !important;
        flex-shrink: 0;
    }
    .avatar-status {
        position: absolute;
        bottom: 5px;
        right: calc(50% - 40px + 55px);
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid white;
    }

    /* ==========================================
       SECTION ICON CIRCLE - FIX WARNA
       ========================================== */
    .section-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(10, 92, 140, 0.1) !important;
        flex-shrink: 0;
    }
    .section-icon i {
        font-size: 1.1rem !important;
        color: var(--primary-color) !important;
    }

    /* ==========================================
       TIPS ICON CIRCLE
       ========================================== */
    .tips-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(75, 85, 99, 0.1) !important;
        flex-shrink: 0;
    }
    .tips-icon i {
        font-size: 0.95rem !important;
        color: var(--secondary-color) !important;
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
       PROGRESS BAR
       ========================================== */
    .progress {
        background-color: var(--light) !important;
        height: 4px;
        border-radius: 2px;
    }
    .progress-bar {
        background-color: var(--primary-color) !important;
    }
    .progress-bar.bg-success {
        background-color: var(--success) !important;
    }
    .progress-bar.bg-danger {
        background-color: var(--danger) !important;
    }

    /* ==========================================
       ALERT - FIX BORDER LEFT
       ========================================== */
    .alert {
        padding: 0.5rem 0.75rem !important;
        margin-bottom: 0.75rem !important;
        font-size: 0.9rem !important;
        border: none !important;
        border-left: 3px solid var(--info) !important;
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
    .alert-primary {
        border-left-color: var(--primary-color) !important;
    }
    .alert-info {
        border-left-color: var(--info) !important;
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
       LIST GROUP
       ========================================== */
    .list-group-item {
        border-color: #e5e7eb !important;
        background: transparent;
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

        .d-flex.gap-2, .d-flex.gap-3, .d-flex.gap-4 {
            gap: 0.25rem !important;
        }

        .avatar-initials {
            width: 70px;
            height: 70px;
            font-size: 1.5rem;
        }

        .avatar-status {
            width: 14px;
            height: 14px;
            bottom: 5px;
            right: calc(50% - 35px + 48px);
        }

        .section-icon {
            width: 32px;
            height: 32px;
        }
        .section-icon i {
            font-size: 1rem !important;
        }

        .tips-icon {
            width: 28px;
            height: 28px;
        }
        .tips-icon i {
            font-size: 0.85rem !important;
        }
    }

    @media (max-width: 576px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 0.5rem;
        }

        .d-flex.gap-2 {
            width: 100%;
            justify-content: flex-start;
        }

        .btn {
            width: auto;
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
                Pengaturan Profil
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ Auth::user()->role == 'master' ? route('master.dashboard') : route('admin.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Pengaturan Profil</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex align-items-center gap-2">
            <small class="text-secondary">
                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->role == 'master' ? 'Master' : 'Admin' }}
            </small>
            @if(Auth::user()->status == 'aktif')
            <span class="badge bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill me-1"></i>Aktif
            </span>
            @else
            <span class="badge bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-x-circle-fill me-1"></i>Nonaktif
            </span>
            @endif
        </div>
    </div>

    <div class="row g-3">
        {{-- LEFT COLUMN - PROFILE INFO --}}
        <div class="col-xl-4 col-lg-5">
            {{-- PROFILE CARD --}}
            <div class="card border-0 mb-3">
                <div class="card-body">
                    <div class="text-center">
                        {{-- Avatar using initials --}}
                        <div class="position-relative d-inline-block mb-2">
                            <div class="avatar-initials">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="avatar-status"
                                 style="background: {{ $user->status == 'aktif' ? 'var(--success)' : 'var(--danger)' }};">
                            </div>
                        </div>

                        {{-- User Info --}}
                        <h5 class="mb-1 fw-semibold" style="font-size: 0.95rem;">{{ $user->name }}</h5>
                        <small class="text-secondary d-block mb-1">
                            <i class="bi bi-at"></i>{{ $user->username }}
                        </small>

                        @if($user->email)
                        <small class="text-secondary d-block mb-2">
                            <i class="bi bi-envelope"></i>{{ $user->email }}
                        </small>
                        @endif

                        {{-- Role Badge --}}
                        <div class="mb-2">
                            @if($user->role == 'master')
                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-shield-check me-1"></i>
                                Master
                            </span>
                            @else
                            <span class="badge bg-info bg-opacity-10 text-info">
                                <i class="bi bi-person-check me-1"></i>
                                Admin
                            </span>
                            @endif
                        </div>

                        {{-- Account Info --}}
                        <div class="border-top pt-2 mt-1">
                            <div class="row g-1">
                                <div class="col-6">
                                    <small class="text-secondary d-block">Terdaftar</small>
                                    <span style="font-size: 0.85rem;">{{ $user->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-secondary d-block">ID User</small>
                                    <span style="font-size: 0.85rem;">#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- USER STATS CARD --}}
            <div class="card border-0 mb-3">
                <div class="card-body">
                    <h6 class="mb-2 fw-semibold" style="font-size: 0.9rem;">
                        <i class="bi bi-info-circle me-1"></i>Informasi Akun
                    </h6>

                    <div class="text-center mb-2">
                        <span class="fw-semibold fs-6" style="color: var(--warning);">
                            {{ \Carbon\Carbon::parse($stats['last_login'])->diffForHumans() }}
                        </span>
                        <small class="text-secondary d-block">Terakhir Aktif</small>
                    </div>

                    <div class="mt-2">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-secondary">Status Akun</small>
                            <small class="text-{{ $user->status == 'aktif' ? 'success' : 'danger' }}">
                                {{ ucfirst($user->status) }}
                            </small>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-{{ $user->status == 'aktif' ? 'success' : 'danger' }}"
                                 style="width: {{ $user->status == 'aktif' ? '100' : '30' }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACCOUNT TIPS CARD --}}
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="mb-2 fw-semibold" style="font-size: 0.9rem;">
                        <i class="bi bi-lightbulb me-1"></i>Tips Keamanan
                    </h6>

                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 px-0 py-1">
                            <div class="d-flex align-items-start gap-2">
                                <div class="tips-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <div>
                                    <span style="font-size: 0.85rem; font-weight: 500;">Password Kuat</span>
                                    <small class="text-secondary d-block">Kombinasi huruf, angka, simbol</small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item border-0 px-0 py-1">
                            <div class="d-flex align-items-start gap-2">
                                <div class="tips-icon">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <span style="font-size: 0.85rem; font-weight: 500;">Jangan Berbagi</span>
                                    <small class="text-secondary d-block">Rahasiakan username & password</small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item border-0 px-0 py-1">
                            <div class="d-flex align-items-start gap-2">
                                <div class="tips-icon">
                                    <i class="bi bi-box-arrow-right"></i>
                                </div>
                                <div>
                                    <span style="font-size: 0.85rem; font-weight: 500;">Logout</span>
                                    <small class="text-secondary d-block">Selalu logout setelah selesai</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN - EDIT PROFILE --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0">
                <div class="card-body p-2 p-md-3">
                    <form action="{{ route('profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        @method('PUT')

                        {{-- PROFILE SECTION --}}
                        <div class="mb-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="section-icon">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;">Informasi Profil</h6>
                                    <small class="text-secondary">Informasi dasar profil Anda</small>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('name') is-invalid @enderror"
                                               id="name"
                                               name="name"
                                               value="{{ old('name', $user->name) }}"
                                               required>
                                    </div>
                                    @error('name')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-at"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control @error('username') is-invalid @enderror"
                                               id="username"
                                               name="username"
                                               value="{{ old('username', $user->username) }}"
                                               required>
                                    </div>
                                    @error('username')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="email" class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               id="email"
                                               name="email"
                                               value="{{ old('email', $user->email) }}">
                                    </div>
                                    @error('email')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                    <small class="text-secondary d-block mt-1">Email opsional untuk notifikasi</small>
                                </div>
                            </div>
                        </div>

                        {{-- PASSWORD SECTION --}}
                        <div class="mb-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="section-icon">
                                    <i class="bi bi-key"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;">Ubah Password</h6>
                                    <small class="text-secondary">Kosongkan jika tidak ingin mengubah password</small>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password"
                                               class="form-control @error('current_password') is-invalid @enderror"
                                               id="current_password"
                                               name="current_password">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('current_password')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password"
                                               class="form-control @error('new_password') is-invalid @enderror"
                                               id="new_password"
                                               name="new_password">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    @error('new_password')
                                        <small class="text-danger d-block mt-1">{{ $message }}</small>
                                    @enderror
                                    <small class="text-secondary d-block mt-1">Minimal 8 karakter</small>
                                </div>

                                <div class="col-md-4">
                                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password"
                                               class="form-control"
                                               id="new_password_confirmation"
                                               name="new_password_confirmation">
                                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="alert alert-info py-1 mt-1 mb-0">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Password minimal 8 karakter, kombinasi huruf dan angka.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ACCOUNT INFO SECTION --}}
                        <div class="mb-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="section-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem;">Informasi Akun</h6>
                                    <small class="text-secondary">Status dan peran akun</small>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label">Peran</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person-badge"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control bg-light"
                                               value="{{ ucfirst($user->role) }}"
                                               readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-circle-fill text-{{ $user->status == 'aktif' ? 'success' : 'danger' }}"></i>
                                        </span>
                                        <input type="text"
                                               class="form-control bg-light"
                                               value="{{ ucfirst($user->status) }}"
                                               readonly>
                                    </div>
                                </div>

                                <div class="col-12">
                                    @if($user->role == 'master')
                                    <div class="alert alert-warning py-1 mt-1 mb-0">
                                        <i class="bi bi-shield-check me-1"></i>
                                        Anda memiliki akses sebagai <strong>Master Administrator</strong>.
                                    </div>
                                    @else
                                    <div class="alert alert-primary py-1 mt-1 mb-0">
                                        <i class="bi bi-person-check me-1"></i>
                                        Anda memiliki akses sebagai <strong>Administrator</strong>.
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="border-top pt-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ Auth::user()->role == 'master' ? route('master.dashboard') : route('admin.dashboard') }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>

                                <div class="d-flex gap-1">
                                    <button type="reset" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise"></i> Reset
                                    </button>
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-save"></i> Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        function togglePassword(buttonId, inputId) {
            const button = document.getElementById(buttonId);
            const input = document.getElementById(inputId);

            if (button && input) {
                button.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            }
        }

        togglePassword('toggleCurrentPassword', 'current_password');
        togglePassword('toggleNewPassword', 'new_password');
        togglePassword('toggleConfirmPassword', 'new_password_confirmation');

        // Form validation
        const form = document.getElementById('profileForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const newPassword = document.getElementById('new_password')?.value;
                const confirmPassword = document.getElementById('new_password_confirmation')?.value;
                const currentPassword = document.getElementById('current_password')?.value;

                if (newPassword && !currentPassword) {
                    e.preventDefault();
                    alert('Harap masukkan password saat ini untuk mengubah password');
                    return false;
                }

                if (newPassword && newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('Konfirmasi password tidak cocok');
                    return false;
                }

                if (newPassword && newPassword.length < 8) {
                    e.preventDefault();
                    alert('Password baru minimal 8 karakter');
                    return false;
                }

                return true;
            });
        }
    });
</script>
@endpush

@endsection
