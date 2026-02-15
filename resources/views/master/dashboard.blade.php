@extends('layouts.app')

@section('title', 'Dashboard Master')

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
        background-color: rgba(10, 92, 140, 0.1) !important;
        flex-shrink: 0;
    }
    .stats-icon-circle i {
        font-size: 1.2rem !important;
        color: var(--primary-color) !important;
    }

    /* ==========================================
       USER AVATAR CIRCLE
       ========================================== */
    .user-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(75, 85, 99, 0.1) !important;
        color: var(--secondary-color) !important;
        font-size: 0.9rem;
        font-weight: 600;
        flex-shrink: 0;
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
    .progress-bar.bg-info {
        background-color: var(--info) !important;
    }
    .progress-bar.bg-warning {
        background-color: var(--warning) !important;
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
       CHART CONTAINER
       ========================================== */
    .chart-container {
        position: relative;
        width: 100%;
        min-height: 200px;
    }

    /* ==========================================
       BREADCRUMB
       ========================================== */
    .breadcrumb {
        font-size: 0.85rem !important;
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

        .d-flex.gap-2, .d-flex.gap-3, .d-flex.gap-4 {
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
            width: 32px;
            height: 32px;
            font-size: 0.85rem;
        }

        .h3 {
            font-size: 1.25rem !important;
        }
    }

    @media (max-width: 576px) {
        .col-md-6 {
            margin-bottom: 0.5rem;
        }

        .border.rounded.p-3 {
            padding: 0.5rem !important;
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
                Dashboard Sistem
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('master.dashboard') }}" class="text-secondary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Overview</li>
                </ol>
            </nav>
        </div>
        <div class="text-end">
            <small class="text-secondary">
                <i class="bi bi-calendar-check me-1"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('d/m/Y') }}
            </small>
        </div>
    </div>

    {{-- STATISTICS CARDS --}}
    <div class="row g-1 mb-3">
        <div class="col-6 col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-secondary d-block mb-0">Total User</small>
                            <span class="fw-semibold fs-5" style="color: var(--primary-color);">{{ $totalUsers }}</span>
                        </div>
                        <div class="stats-icon-circle">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                    <div class="mt-1">
                        <div class="d-flex justify-content-between">
                            <small class="text-success">
                                <i class="bi bi-check-circle me-1"></i>{{ $activeUsers }} Aktif
                            </small>
                            <small class="text-danger">
                                {{ $inactiveUsers }} Nonaktif
                            </small>
                        </div>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-success" style="width: {{ $totalUsers > 0 ? ($activeUsers/$totalUsers)*100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-secondary d-block mb-0">Total Merk</small>
                            <span class="fw-semibold fs-5" style="color: var(--dark);">{{ $totalMerks }}</span>
                        </div>
                        <div class="stats-icon-circle">
                            <i class="bi bi-tags"></i>
                        </div>
                    </div>
                    <div class="mt-1">
                        <small class="text-secondary">Total Dealer: {{ $systemSummary['dealer_count'] }}</small>
                        <div class="progress mt-1">
                            <div class="progress-bar" style="width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-secondary d-block mb-0">Total Dealer</small>
                            <span class="fw-semibold fs-5" style="color: var(--info);">{{ $totalDealers }}</span>
                        </div>
                        <div class="stats-icon-circle">
                            <i class="bi bi-shop"></i>
                        </div>
                    </div>
                    <div class="mt-1">
                        <small class="text-secondary">Merk terbanyak: {{ $systemSummary['merk_with_most_dealers'] }}</small>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-info" style="width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-secondary d-block mb-0">Total Type</small>
                            <span class="fw-semibold fs-5" style="color: var(--warning);">{{ $totalTypes }}</span>
                        </div>
                        <div class="stats-icon-circle">
                            <i class="bi bi-car-front"></i>
                        </div>
                    </div>
                    <div class="mt-1">
                        <small class="text-secondary">Rata² Pajak: Rp {{ number_format($typesStats->avg_pajak ?? 0, 0, ',', '.') }}</small>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-warning" style="width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT ROW --}}
    <div class="row g-3 mb-3">
        {{-- LEFT COLUMN --}}
        <div class="col-xl-8">
            {{-- DEALER BY MERK CHART --}}
            <div class="card border-0 mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-bar-chart me-2"></i>Distribusi Dealer per Merk
                        </h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $totalDealers }} Dealer</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="chart-container">
                        <canvas id="dealerChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            {{-- USER REGISTRATION TREND --}}
            <div class="card border-0">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-graph-up me-2"></i>Trend Registrasi User
                        </h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary">7 hari</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="chart-container">
                        <canvas id="userTrendChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-xl-4">
            {{-- RECENT USERS --}}
            <div class="card border-0 mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-person-plus me-2"></i>User Terbaru
                        </h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $recentUsers->count() }} user</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="list-group list-group-flush">
                        @foreach($recentUsers as $user)
                        <div class="list-group-item border-0 px-0 py-1">
                            <div class="d-flex align-items-center gap-2">
                                <div class="user-avatar-circle">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold" style="font-size: 0.9rem;">{{ $user->name }}</span>
                                        @if($user->role == 'master')
                                        <span class="badge bg-warning bg-opacity-10 text-warning">{{ ucfirst($user->role) }}</span>
                                        @else
                                        <span class="badge bg-info bg-opacity-10 text-info">{{ ucfirst($user->role) }}</span>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-secondary">@ {{ $user->username }}</small>
                                        @if($user->status == 'aktif')
                                        <small class="text-success">
                                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                            Aktif
                                        </small>
                                        @else
                                        <small class="text-danger">
                                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                            Nonaktif
                                        </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- TOP 5 TYPES BY PAJAK --}}
            <div class="card border-0 mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-arrow-up-circle me-2"></i>Top 5 Type (Pajak)
                        </h5>
                        <small class="text-secondary">Max: Rp {{ number_format($typesStats->max_pajak ?? 0, 0, ',', '.') }}</small>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="list-group list-group-flush">
                        @foreach($topTypes as $index => $type)
                        <div class="list-group-item border-0 px-0 py-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold" style="font-size: 0.9rem;">{{ $type->nama_type }}</span>
                                    <small class="text-secondary d-block">
                                        {{ $type->merk->nama_merk ?? 'N/A' }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <span style="color: var(--warning); font-weight: 600;">
                                        Rp {{ number_format($type->pajak_normal, 0, ',', '.') }}
                                    </span>
                                    <small class="text-secondary d-block">Rank #{{ $index + 1 }}</small>
                                </div>
                            </div>
                            @php
                                $percentage = $typesStats->max_pajak > 0 ? ($type->pajak_normal / $typesStats->max_pajak) * 100 : 0;
                            @endphp
                            <div class="progress mt-1">
                                <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- MERK SUMMARY --}}
            <div class="card border-0">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-tags me-2"></i>Ringkasan Merk
                        </h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $totalMerks }} Merk</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    <div class="list-group list-group-flush">
                        @foreach($merksWithDealers->take(5) as $merk)
                        <div class="list-group-item border-0 px-0 py-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold" style="font-size: 0.9rem;">{{ $merk->nama_merk }}</span>
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $merk->dealers_count }} dealer</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SYSTEM SUMMARY --}}
    <div class="card border-0 mb-3">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-info-circle me-2"></i>Ringkasan Sistem
                </h5>
                <span class="badge bg-primary bg-opacity-10 text-primary">{{ \Carbon\Carbon::now()->format('H:i') }}</span>
            </div>
        </div>
        <div class="card-body p-2">
            <div class="row g-1">
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <small class="text-secondary d-block">Total Entitas</small>
                        <span class="fw-semibold fs-5" style="color: var(--primary-color);">{{ $systemSummary['total_entities'] }}</span>
                        <small class="text-secondary d-block">User+Merk+Dealer+Type</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <small class="text-secondary d-block">Rata² Pajak</small>
                        <span class="fw-semibold fs-5" style="color: var(--warning);">
                            Rp {{ number_format($systemSummary['avg_pajak'], 0, ',', '.') }}
                        </span>
                        <small class="text-secondary d-block">Semua Type</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <small class="text-secondary d-block">Merk Terpopuler</small>
                        <span class="fw-semibold fs-6" style="color: var(--dark);">{{ $systemSummary['merk_with_most_dealers'] }}</span>
                        <small class="text-secondary d-block">Dealer terbanyak</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <small class="text-secondary d-block">Total Dealer</small>
                        <span class="fw-semibold fs-5" style="color: var(--info);">{{ $systemSummary['dealer_count'] }}</span>
                        <small class="text-secondary d-block">Semua Merk</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MERK & DEALER DISTRIBUTION --}}
    <div class="card border-0">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-distribute-vertical me-2"></i>Distribusi Dealer per Merk
                </h5>
                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $totalMerks }} Merk</span>
            </div>
        </div>
        <div class="card-body p-2">
            <div class="row g-1">
                @foreach($merksWithDealers as $merk)
                <div class="col-md-4 col-lg-3 col-6">
                    <div class="p-2 border rounded h-100">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div>
                                <span class="fw-semibold" style="font-size: 0.9rem;">{{ $merk->nama_merk }}</span>
                                <small class="text-secondary d-block">{{ $merk->created_at->format('d/m/Y') }}</small>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $merk->dealers_count }} dealer</span>
                        </div>
                        @php
                            $maxDealers = $merksWithDealers->max('dealers_count');
                            $percentage = $maxDealers > 0 ? ($merk->dealers_count / $maxDealers) * 100 : 0;
                        @endphp
                        <div class="progress mt-1">
                            <div class="progress-bar" style="width: {{ $percentage }}%;"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dealer by Merk Chart
        const dealerCtx = document.getElementById('dealerChart').getContext('2d');
        const dealerLabels = {!! json_encode($dealersByMerk->pluck('nama_merk')) !!};
        const dealerData = {!! json_encode($dealersByMerk->pluck('dealer_count')) !!};

        new Chart(dealerCtx, {
            type: 'bar',
            data: {
                labels: dealerLabels,
                datasets: [{
                    label: 'Jumlah Dealer',
                    data: dealerData,
                    backgroundColor: 'rgba(10, 92, 140, 0.7)',
                    borderColor: 'rgba(10, 92, 140, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 11 } }
                    },
                    x: {
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });

        // User Trend Chart
        const trendCtx = document.getElementById('userTrendChart').getContext('2d');
        const trendLabels = {!! json_encode($userStats->pluck('date')) !!};
        const trendData = {!! json_encode($userStats->pluck('count')) !!};

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'User Baru',
                    data: trendData,
                    borderColor: 'rgba(10, 92, 140, 1)',
                    backgroundColor: 'rgba(10, 92, 140, 0.05)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 2,
                    pointHoverRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 11 } }
                    },
                    x: {
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>
@endpush

@endsection
