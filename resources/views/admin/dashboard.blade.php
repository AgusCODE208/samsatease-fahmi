@extends('layouts.app')

@section('title', 'Dashboard Admin')

<style>
    /* GLOBAL FONT SIZING - UKURAN NORMAL, JANGAN KEKECILAN */
    * {
        font-size: 0.95rem !important;
    }

    /* HEADING - BEDA SEDIKIT BIAR ADA HIERARKI */
    h1, h2, h3, h4, h5, h6,
    .h1, .h2, .h3, .h4, .h5, .h6 {
        font-size: 1rem !important;
        margin-bottom: 0.25rem !important;
        font-weight: 600 !important;
    }

    h4.fw-semibold {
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
    .form-label {
        font-size: 0.85rem !important;
        margin-bottom: 0.15rem !important;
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

    /* NUMBER FORMAT - ANGKA PENTING AGAR LEBIH MENONJOL */
    .fw-semibold.fs-6,
    span.fw-semibold:not(.badge *):not(.btn *) {
        font-size: 1rem !important;
        font-weight: 600;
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

    /* STATS ICON - UKURAN NORMAL */
    .stats-icon-circle {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6 !important;
        flex-shrink: 0;
    }
    .stats-icon-circle i {
        font-size: 1.1rem !important;
        color: #4b5563 !important;
    }

    /* RANK CIRCLE */
    .rank-circle {
        width: 28px !important;
        height: 28px !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.8rem !important;
        background: #f3f4f6 !important;
        color: #1f2937 !important;
    }

    /* PROGRESS BAR */
    .progress {
        height: 4px !important;
        background-color: #f3f4f6 !important;
        margin-top: 3px !important;
    }

    /* RESPONSIVE */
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
        .stats-icon-circle {
            width: 36px !important;
            height: 36px !important;
        }
        .stats-icon-circle i {
            font-size: 1rem !important;
        }
        .btn-sm {
            font-size: 0.75rem !important;
            padding: 0.2rem 0.4rem !important;
        }
    }

    /* OVERRIDE INLINE STYLES YANG NGECILIN FONT */
    [style*="font-size"] {
        font-size: 0.95rem !important;
    }

    /* PERBAIKAN UNTUK ELEMEN YANG KEKECILAN */
    .card-body .text-secondary.d-block {
        font-size: 0.8rem !important;
    }

    /* ANGKA RUPIAH DI CARD KECIL */
    .p-2.border.rounded .fw-semibold {
        font-size: 0.95rem !important;
    }

    /* PERSENTASE PERUBAHAN */
    .text-success.d-block, .text-danger.d-block {
        font-size: 0.75rem !important;
    }

    /* TOTAL TRANSAKSI DI TOP DEALER */
    .badge.bg-light {
        font-size: 0.75rem !important;
    }

    /* LABEL STCK, FAKTUR DLL */
    .text-secondary[style*="font-size"] {
        font-size: 0.8rem !important;
    }
</style>

@section('content')
<div class="container-fluid px-2 px-md-3">

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success border-0 mb-2 py-2" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2" style="font-size: 0.9rem;"></i>
            <span style="font-size: 0.9rem;">{{ session('success') }}</span>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger border-0 mb-2 py-2" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 0.9rem;"></i>
            <span style="font-size: 0.9rem;">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 fw-semibold" style="font-size: 1.2rem !important;">Dashboard Admin</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-secondary">Dashboard</a></li>
                    <li class="breadcrumb-item active">Hari Ini</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-secondary">
                <i class="bi bi-calendar-check"></i>
                {{ \Carbon\Carbon::now()->translatedFormat('d/m/Y') }}
            </span>
            <span class="badge bg-light">{{ \Carbon\Carbon::now()->format('H:i') }}</span>
        </div>
    </div>

    {{-- QUICK ACTION BUTTONS --}}
    <div class="card border-0 mb-3">
        <div class="card-body py-2 px-3">
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a href="{{ route('admin.management.index') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Management
                </a>
                <a href="{{ route('admin.transaksi.dealer') }}" class="btn btn-sm btn-outline-info">
                    <i class="bi bi-shop"></i> Per Dealer
                </a>
                <a href="{{ route('admin.rekap.index') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-calculator"></i> Rekap Keuangan
                </a>
                <a href="{{ route('admin.export.rekap') }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-download"></i> Export Rekapan
                </a>
                <a href="{{ route('admin.bpkb.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-file-earmark-text"></i> BPKB
                </a>
                <a href="{{ route('admin.export.tagihan') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-receipt"></i> Tagihan
                </a>
            </div>
        </div>
    </div>

    {{-- TODAY'S OVERVIEW --}}
    <div class="card border-0 mb-3">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-calendar-day me-1"></i>Overview Hari Ini
                </h5>
                <span class="badge bg-light">{{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2">
                {{-- Faktur --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2 border rounded">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stats-icon-circle">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div>
                                <span class="text-secondary d-block">Faktur</span>
                                <span class="fw-semibold fs-6">{{ $todayFaktur }}</span>
                                <span class="text-secondary d-block small">Rp {{ number_format($todayFakturValue, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Proses --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2 border rounded">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stats-icon-circle">
                                <i class="bi bi-gear"></i>
                            </div>
                            <div>
                                <span class="text-secondary d-block">Proses</span>
                                <span class="fw-semibold fs-6">{{ $todayProses }}</span>
                                <span class="text-secondary d-block small">Rp {{ number_format($todayProsesAdm1 , 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- STNK --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2 border rounded">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stats-icon-circle">
                                <i class="bi bi-card-text"></i>
                            </div>
                            <div>
                                <span class="text-secondary d-block">STNK</span>
                                <span class="fw-semibold fs-6">{{ $todayStnk }}</span>
                                <span class="text-secondary d-block small">Rp {{ number_format($todayStnkTotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Rekap --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2 border rounded">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stats-icon-circle">
                                <i class="bi bi-calculator"></i>
                            </div>
                            <div>
                                <span class="text-secondary d-block">Rekap</span>
                                <span class="fw-semibold fs-6">{{ $todayJumlah }}</span>
                                <span class="text-secondary d-block small">Rp {{ number_format($todayJumlahTotalFaktur, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- BPKB --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2 border rounded">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stats-icon-circle">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div>
                                <span class="text-secondary d-block">BPKB</span>
                                <span class="fw-semibold fs-6">{{ $todayBpkb }}</span>
                                <span class="text-secondary d-block small">Dokumen</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Completion --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="p-2 border rounded">
                        <div class="d-flex align-items-center gap-2">
                            <div class="stats-icon-circle">
                                <i class="bi bi-check-all"></i>
                            </div>
                            <div>
                                <span class="text-secondary d-block">Completion</span>
                                <span class="fw-semibold fs-6">{{ round($todaySummary['completed_rate'], 1) }}%</span>
                                <span class="text-secondary d-block small">{{ $todayStnk }}/{{ $todayFaktur }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="row g-3">
        {{-- LEFT COLUMN --}}
        <div class="col-12 col-lg-8">
            {{-- FINANCIAL SUMMARY --}}
            <div class="card border-0 mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-cash-stack me-1"></i>Ringkasan Keuangan Hari Ini
                        </h5>
                        <a href="{{ route('admin.rekap.index') }}" class="btn btn-sm btn-link text-secondary p-0">
                            Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="p-2 border rounded">
                                <span class="text-secondary d-block small">Total Transfer</span>
                                <span class="fw-semibold">Rp {{ number_format($todayJumlahTransfer, 0, ',', '.') }}</span>
                                <div class="progress mt-1"><div class="progress-bar bg-success" style="width: 100%"></div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 border rounded">
                                <span class="text-secondary d-block small">Total Faktur</span>
                                <span class="fw-semibold">Rp {{ number_format($todayJumlahTotalFaktur, 0, ',', '.') }}</span>
                                <div class="progress mt-1"><div class="progress-bar bg-warning" style="width: 100%"></div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 border rounded">
                                <span class="text-secondary d-block small">Total STCK</span>
                                <span class="fw-semibold">Rp {{ number_format($todayJumlahTotalStck, 0, ',', '.') }}</span>
                                <div class="progress mt-1"><div class="progress-bar" style="width: 100%; background-color: #6b7280;"></div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-2 border rounded">
                                <span class="text-secondary d-block small">Sisa Uang</span>
                                <span class="fw-semibold text-success">Rp {{ number_format($todayJumlahSisaUang, 0, ',', '.') }}</span>
                                <div class="progress mt-1"><div class="progress-bar bg-success" style="width: 100%"></div></div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="d-flex flex-wrap justify-content-between">
                                <span class="text-secondary small">Rata² Pajak: Rp {{ number_format($todaySummary['average_pajak'], 0, ',', '.') }}</span>
                                <span class="text-secondary small">Total Transaksi: {{ $todaySummary['total_transactions'] }}</span>
                                <span class="text-secondary small">Sisa Kurang: <span class="text-danger">Rp {{ number_format($todayJumlahSisaKurang, 0, ',', '.') }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RECENT TRANSACTIONS --}}
            <div class="card border-0">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-clock-history me-1"></i>Transaksi Terbaru Hari Ini
                        </h5>
                        <a href="{{ route('admin.management.index') }}" class="btn btn-sm btn-link text-secondary p-0">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No Mesin</th>
                                    <th>Pemilik</th>
                                    <th>Dealer</th>
                                    <th>Type</th>
                                    <th class="text-end">Pajak</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentFakturs as $faktur)
                                <tr>
                                    <td><code>{{ $faktur->no_mesin }}</code></td>
                                    <td>{{ $faktur->nama_pemilik }}</td>
                                    <td><span class="text-secondary">{{ $faktur->dealer->nama_singkat ?? $faktur->dealer->nama_dealer }}</span></td>
                                    <td><span class="badge bg-light" style="color: var(--primary-color); font-size: 0.9rem;">{{ $faktur->type->nama_type }}</span></td>
                                    <td class="text-end">Rp {{ number_format($faktur->pajak, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @php
                                            $hasStnk = $faktur->stnk()->exists();
                                            $hasProses = $faktur->proses()->exists();
                                        @endphp
                                        <span class="badge bg-light" style="color: var(--primary-color); font-size: 0.9rem;">
                                            {{ $hasStnk ? 'Selesai' : ($hasProses ? 'Proses' : 'Baru') }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-secondary">
                                        <i class="bi bi-inbox me-1"></i>Belum ada transaksi hari ini
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-12 col-lg-4">
            {{-- PERIOD COMPARISON --}}
            <div class="card border-0 mb-3">
                <div class="card-header">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-graph-up me-1"></i>Perbandingan Periode
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        {{-- Faktur --}}
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-light me-1">F</span>
                                    <span>Faktur</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-semibold">{{ $todayFaktur }}</span>
                                    <span class="d-block {{ $comparison['faktur']['change'] >= 0 ? 'text-success' : 'text-danger' }} small">
                                        <i class="bi bi-arrow-{{ $comparison['faktur']['change'] >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs(round($comparison['faktur']['change'], 1)) }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                        {{-- STNK --}}
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-light me-1">S</span>
                                    <span>STNK</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-semibold">{{ $todayStnk }}</span>
                                    <span class="d-block {{ $comparison['stnk']['change'] >= 0 ? 'text-success' : 'text-danger' }} small">
                                        <i class="bi bi-arrow-{{ $comparison['stnk']['change'] >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs(round($comparison['stnk']['change'], 1)) }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                        {{-- Nilai Transaksi --}}
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-light me-1">¥</span>
                                    <span>Nilai Transaksi</span>
                                </div>
                                <div class="text-end">
                                    <span class="fw-semibold">Rp {{ number_format($todayJumlahTotalFaktur/1000000, 1, ',', '.') }}JT</span>
                                    <span class="d-block {{ $comparison['total_value']['change'] >= 0 ? 'text-success' : 'text-danger' }} small">
                                        <i class="bi bi-arrow-{{ $comparison['total_value']['change'] >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs(round($comparison['total_value']['change'], 1)) }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2 mt-2">
                        <div class="col-4">
                            <div class="p-2 border rounded text-center">
                                <span class="text-secondary d-block small">Minggu</span>
                                <span class="fw-semibold fs-6">{{ $weeklyFaktur }}</span>
                                <span class="text-secondary d-block small">faktur</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded text-center">
                                <span class="text-secondary d-block small">Bulan</span>
                                <span class="fw-semibold fs-6">{{ $monthlyFaktur }}</span>
                                <span class="text-secondary d-block small">faktur</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded text-center">
                                <span class="text-secondary d-block small">Tahun</span>
                                <span class="fw-semibold fs-6">{{ $yearlyFaktur }}</span>
                                <span class="text-secondary d-block small">faktur</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOP DEALERS TODAY --}}
            <div class="card border-0">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-trophy me-1"></i>Top Dealer Hari Ini
                        </h5>
                        <span class="badge bg-light">{{ $topDealers->count() }} dealer</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($topDealers as $index => $dealer)
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rank-circle">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>{{ $dealer->nama_dealer }}</span>
                                        <span class="badge bg-light">{{ $dealer->total_transaksi }}</span>
                                    </div>
                                    @php
                                        $maxTransaction = $topDealers->max('total_transaksi');
                                        $percentage = $maxTransaction > 0 ? ($dealer->total_transaksi / $maxTransaction) * 100 : 0;
                                    @endphp
                                    <div class="progress mt-1">
                                        <div class="progress-bar" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if($topDealers->isEmpty())
                        <div class="text-center py-3 text-secondary">
                            <i class="bi bi-shop d-block mb-1" style="font-size: 1.5rem;"></i>
                            <span>Belum ada transaksi dealer hari ini</span>
                        </div>
                        @endif
                    </div>
                    <div class="mt-3 text-center">
                        <a href="{{ route('admin.transaksi.dealer') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrow-right-circle"></i> Lihat Semua Dealer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- STATISTICAL SUMMARY --}}
    <div class="card border-0 mt-3">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-bar-chart me-1"></i>Statistik Kumulatif
                </h5>
                <span class="text-secondary small">Update: {{ \Carbon\Carbon::now()->format('H:i') }}</span>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <span class="text-secondary d-block small">Minggu Ini</span>
                        <span class="fw-semibold fs-6">{{ $weeklyFaktur }}</span>
                        <span class="text-secondary d-block small">Rp {{ number_format($weeklyTotal/1000000, 1, ',', '.') }}JT</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <span class="text-secondary d-block small">Bulan Ini</span>
                        <span class="fw-semibold fs-6">{{ $monthlyFaktur }}</span>
                        <span class="text-secondary d-block small">Rp {{ number_format($monthlyTotal/1000000, 1, ',', '.') }}JT</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <span class="text-secondary d-block small">Tahun Ini</span>
                        <span class="fw-semibold fs-6">{{ $yearlyFaktur }}</span>
                        <span class="text-secondary d-block small">Rp {{ number_format($yearlyTotal/1000000, 1, ',', '.') }}JT</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded text-center">
                        <span class="text-secondary d-block small">Completion</span>
                        <span class="fw-semibold fs-6">{{ round($todaySummary['completed_rate'], 1) }}%</span>
                        <span class="text-secondary d-block small">rate hari ini</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hover effect minimal
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 2px 4px rgba(0,0,0,0.05)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.boxShadow = '0 1px 3px rgba(0,0,0,0.05)';
            });
        });
    });
</script>
@endpush

@endsection
