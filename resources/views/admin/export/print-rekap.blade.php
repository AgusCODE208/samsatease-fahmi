<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Rekap Keuangan' }}</title>
    <style>
        /* RESET UNTUK PRINT - A4 PORTRAIT */
        @media print {
            @page {
                margin: 1.5cm;
                size: A4 portrait;
            }
            body {
                margin: 0;
                padding: 0;
                font-size: 10.5pt;
            }
            .no-print {
                display: none !important;
            }
        }

        /* STYLE UNTUK SCREEN & PRINT */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            line-height: 1.2;
            margin: 0 auto;
            padding: 0;
            max-width: 100%;
            width: 100%;
        }

        /* KONTEN UTAMA - BIAR PAS DI TENGAH */
        .print-content {
            width: 100%;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
        }

        /* HEADER DOKUMEN */
        .header {
            text-align: center;
            margin: 0 0 10px 0;
            border-bottom: 2px solid #000;
            padding: 5px 0 8px 0;
            width: 100%;
        }

        .header h1 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0 0 3px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .header .subtitle {
            font-size: 10pt;
            margin: 0;
            color: #333;
        }

        /* JUDUL TABEL */
        .table-title {
            text-align: center;
            margin: 10px 0 5px 0;
            font-size: 13pt;
            font-weight: bold;
            background: #f0f0f0;
            padding: 4px;
            border: 1px solid #000;
            width: 100%;
            box-sizing: border-box;
        }

        /* TABEL UTAMA */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            margin: 0 0 10px 0;
            border: 1px solid #000;
            table-layout: fixed; /* BIAR KOLOM RATA */
            word-wrap: break-word;
        }

        th, td {
            border: 1px solid #000;
            padding: 3px 2px;
            vertical-align: middle;
        }

        th {
            background: #e5e5e5;
            font-weight: bold;
            text-align: center;
            font-size: 9pt;
            white-space: normal;
            line-height: 1.1;
        }

        td {
            font-size: 9pt;
            line-height: 1.1;
        }

        /* ALIGNMENT */
        .text-left {
            text-align: left;
            padding-left: 4px;
        }
        .text-right {
            text-align: right;
            padding-right: 4px;
        }
        .text-center {
            text-align: center;
        }

        /* TOMBOL CETAK */
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 8px 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            z-index: 9999;
            font-size: 11pt;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .print-btn:hover {
            background: #0056b3;
        }

        /* STCK GROUP STYLING */
        .stck-group-header {
            background-color: #d4edda !important;
            font-weight: bold;
            color: #155724;
            text-align: center;
        }

        .stck-sub-header {
            background-color: #e9f7e9 !important;
            font-weight: 500;
            font-size: 8.5pt;
        }

        .stck-left-border {
            border-left: 2px solid #000 !important;
        }

        /* TOTAL ROW */
        .total-row {
            font-weight: bold;
            background: #f0f0f0;
        }

        .total-row td {
            font-weight: bold;
            background: #f0f0f0;
        }

        /* GRAND TOTAL */
        .grand-total {
            background: #cce5ff !important;
            font-weight: bold;
        }

        .grand-total td {
            background: #cce5ff !important;
            font-weight: bold;
        }

        /* SISA KURANG/UANG */
        .sisa-kurang {
            color: #dc3545;
            font-weight: bold;
        }

        .sisa-uang {
            color: #28a745;
            font-weight: bold;
        }

        /* PROGRESIF INFO */
        .progresif-info {
            font-size: 7pt;
            color: #666;
            display: block;
            font-style: italic;
        }

        /* NAMA PEMILIK & TYPE */
        td.text-left {
            font-size: 8.5pt;
            padding-left: 4px;
            padding-right: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
            word-break: break-word;
        }

        /* NUMBER FORMAT */
        td.text-right {
            font-family: 'Courier New', monospace;
            font-weight: 500;
            font-size: 9pt;
        }

        /* BARIS TOTAL */
        tr.total-row td:first-child {
            text-align: right;
            padding-right: 8px;
            font-style: italic;
            font-size: 9pt;
        }

        /* BARIS GRAND TOTAL */
        tr.grand-total td:first-child {
            text-align: right;
            padding-right: 8px;
            font-weight: bold;
            font-size: 9pt;
        }

        /* RESPONSIVE UNTUK PRINT */
        @media print {
            body {
                padding: 0;
                font-size: 10.5pt;
                width: 100%;
            }

            .print-content {
                width: 100%;
                margin: 0;
                padding: 0;
            }

            table {
                font-size: 9pt;
                page-break-inside: auto;
                width: 100%;
                border: 1px solid #000;
            }

            th, td {
                padding: 2px 2px;
                font-size: 9pt;
            }

            th {
                font-size: 9pt;
            }

            .header h1 {
                font-size: 16pt;
                margin: 0;
            }

            .table-title {
                font-size: 13pt;
                margin: 8px 0 3px 0;
                padding: 3px;
            }

            /* CEGAH POTONG TABEL */
            tr {
                page-break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            /* PASTIKAN TIDAK OVERFLOW */
            .print-content {
                overflow: visible;
            }

            td, th {
                overflow: visible;
                white-space: normal;
                word-wrap: break-word;
            }
        }

        /* LANDSCAPE UNTUK TABEL LEBAR */
        @media print and (orientation: landscape) {
            @page {
                size: A4 landscape;
                margin: 1cm;
            }

            table {
                font-size: 8.5pt;
            }

            th, td {
                padding: 2px 1.5px;
            }
        }

        /* PAGE BREAK */
        .page-break {
            page-break-before: always;
        }

        /* FOOTER */
        .page-footer {
            font-size: 8pt;
            text-align: center;
            color: #666;
            margin-top: 5px;
            border-top: 1px dashed #ccc;
            padding-top: 3px;
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- TOMBOL CETAK -->
    <button class="print-btn no-print" onclick="window.print()">
        🖨️ Cetak / Print
    </button>

    <!-- KONTEN UTAMA - DI TENGAH -->
    <div class="print-content">

        <!-- HEADER -->
        <div class="header">
            <h1>{{ $title ?? 'DATA TERIMA FAKTUR' }}</h1>
            <div class="subtitle">
                Tanggal: {{ date('d/m/Y H:i') }}
            </div>
        </div>

        <!-- TABEL 1: DATA FAKTUR -->
        @if(in_array('faktur', $exportTables) && !empty($fakturColumns) && $fakturData->count() > 0)
        <div style="width: 100%;">
            <table>
                <thead>
                    <tr>
                        @if(in_array('no', $fakturColumns))<th style="width: 4%;">NO</th>@endif
                        @if(in_array('nama', $fakturColumns))<th class="text-left" style="width: 15%;">NAMA PEMILIK</th>@endif
                        @if(in_array('dealer', $fakturColumns))<th style="width: 5%;">DLR</th>@endif
                        @if(in_array('tahun', $fakturColumns))<th style="width: 5%;">THN</th>@endif
                        @if(in_array('type', $fakturColumns))<th class="text-left" style="width: 12%;">TYPE</th>@endif
                        @if(in_array('no_polisi', $fakturColumns))<th style="width: 8%;">NO POL</th>@endif
                        @if(in_array('pajak', $fakturColumns))<th class="text-right" style="width: 9%;">PAJAK</th>@endif
                        @if(in_array('adm', $fakturColumns))<th class="text-right" style="width: 8%;">ADM</th>@endif
                        @if(in_array('tahun_acc', $fakturColumns))<th style="width: 6%;">THN ACC</th>@endif
                        @if(in_array('wilayah', $fakturColumns))<th style="width: 5%;">WIL</th>@endif
                        @if(in_array('wilayah_beranak', $fakturColumns))<th style="width: 7%;">WILAYAH²</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPajak = 0;
                        $totalAdm = 0;
                        $counter = 1;
                    @endphp

                    @foreach($fakturData as $faktur)
                    @php
                        $pajak = $faktur->stnk ? $faktur->stnk->pajak : $faktur->pajak;
                        $adm2 = $faktur->adm2 ?? 0;

                        $totalPajak += $pajak;
                        $totalAdm += $adm2;

                        $progresifKe = $faktur->stnk ? $faktur->stnk->progresif_ke : 1;
                    @endphp
                    <tr>
                        @if(in_array('no', $fakturColumns))<td class="text-center">{{ $counter++ }}</td>@endif
                        @if(in_array('nama', $fakturColumns))
                            <td class="text-left">{{ Str::limit($faktur->nama_pemilik ?? '-', 25) }}</td>
                        @endif
                        @if(in_array('dealer', $fakturColumns))
                            <td class="text-center">{{ $faktur->dealer->nama_singkat ?? substr($faktur->dealer->nama_dealer ?? '-', 0, 3) }}</td>
                        @endif
                        @if(in_array('tahun', $fakturColumns))
                            <td class="text-center">{{ $faktur->stnk->tahun ?? '-' }}</td>
                        @endif
                        @if(in_array('type', $fakturColumns))
                            <td class="text-left">{{ Str::limit($faktur->type->nama_type ?? '-', 15) }}</td>
                        @endif
                        @if(in_array('no_polisi', $fakturColumns))
                            <td class="text-center">{{ $faktur->stnk->no_polisi ?? '-' }}</td>
                        @endif
                        @if(in_array('pajak', $fakturColumns))
                            <td class="text-right">
                                {{ number_format($pajak, 0, ',', '.') }}
                                @if($progresifKe > 1)
                                    <span class="progresif-info">(P-{{ $progresifKe }})</span>
                                @endif
                            </td>
                        @endif
                        @if(in_array('adm', $fakturColumns))
                            <td class="text-right">{{ number_format($adm2, 0, ',', '.') }}</td>
                        @endif
                        @if(in_array('tahun_acc', $fakturColumns))
                            <td class="text-center">{{ $faktur->stnk->tahun_acc ?? '-' }}</td>
                        @endif
                        @if(in_array('wilayah', $fakturColumns))
                            <td class="text-center">{{ $faktur->wilayah->nama_wilayah ?? '-' }}</td>
                        @endif
                        @if(in_array('wilayah_beranak', $fakturColumns))
                            <td class="text-center">{{ Str::limit($faktur->wilayahBeranak->nama_wilayah_beranak ?? '-', 8) }}</td>
                        @endif
                    </tr>
                    @endforeach

                    @if($fakturData->count() > 0)
                    @php
                        $orderedColumns = [];
                        $columnOrder = ['no', 'nama', 'dealer', 'tahun', 'type', 'no_polisi', 'pajak', 'adm', 'tahun_acc', 'wilayah', 'wilayah_beranak'];

                        foreach ($columnOrder as $col) {
                            if (in_array($col, $fakturColumns)) {
                                $orderedColumns[] = $col;
                            }
                        }

                        $pajakPosition = array_search('pajak', $orderedColumns);
                        $admPosition = array_search('adm', $orderedColumns);
                        $totalColumns = count($orderedColumns);

                        $totalKeseluruhan = $totalPajak + $totalAdm;
                    @endphp

                    <!-- BARIS TOTAL PAJAK & ADM -->
                    <tr class="total-row">
                        @for($i = 0; $i < $totalColumns; $i++)
                            @php
                                $currentCol = $orderedColumns[$i];
                            @endphp

                            @if($i < $pajakPosition)
                                @if($i == 0)
                                    <td colspan="{{ $pajakPosition }}" class="text-right">TOTAL :</td>
                                @endif
                            @elseif($i == $pajakPosition)
                                <td class="text-right">{{ number_format($totalPajak, 0, ',', '.') }}</td>
                            @elseif($i == $admPosition)
                                <td class="text-right">{{ number_format($totalAdm, 0, ',', '.') }}</td>
                            @else
                                <td></td>
                            @endif
                        @endfor
                    </tr>

                    <!-- BARIS GRAND TOTAL -->
                    <tr class="grand-total">
                        @for($i = 0; $i < $totalColumns; $i++)
                            @php
                                $currentCol = $orderedColumns[$i];
                            @endphp

                            @if($i < $pajakPosition)
                                @if($i == 0)
                                    <td colspan="{{ $pajakPosition }}" class="text-right">TOTAL KESELURUHAN :</td>
                                @endif
                            @elseif($i == $pajakPosition)
                                <td></td>
                            @elseif($i == $admPosition)
                                <td class="text-right">{{ number_format($totalKeseluruhan, 0, ',', '.') }}</td>
                            @else
                                <td></td>
                            @endif
                        @endfor
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @endif

        <!-- TABEL 2: RINGKASAN KEUANGAN -->
        @if(in_array('ringkasan', $exportTables) && !empty($ringkasanColumns) && $rekapGroups->count() > 0)
        <div style="margin-top: 12px; width: 100%;">
            <h3 class="table-title">KEUANGAN</h3>
            <table>
                <thead>
                    <tr>
                        @if(in_array('no', $ringkasanColumns))<th style="width: 4%;">NO</th>@endif
                        @if(in_array('tanggal', $ringkasanColumns))<th style="width: 8%;">TANGGAL</th>@endif
                        @if(in_array('transfer', $ringkasanColumns))<th class="text-right" style="width: 8%;">TRANSFER</th>@endif
                        @if(in_array('sisa_lama', $ringkasanColumns))<th class="text-right" style="width: 8%;">SISA LAMA</th>@endif
                        @if(in_array('total_faktur', $ringkasanColumns))<th class="text-right" style="width: 9%;">TOTAL FAKTUR</th>@endif

                        @if(in_array('stck_manual_qty', $ringkasanColumns) || in_array('stck_manual_nominal', $ringkasanColumns))
                            @if(in_array('stck_manual_qty', $ringkasanColumns) && in_array('stck_manual_nominal', $ringkasanColumns))
                                <th colspan="2" class="stck-group-header stck-left-border" style="width: 10%;">STCK MANUAL</th>
                            @else
                                @if(in_array('stck_manual_qty', $ringkasanColumns))<th class="stck-group-header stck-left-border" style="width: 5%;">QTY</th>@endif
                                @if(in_array('stck_manual_nominal', $ringkasanColumns))<th class="stck-group-header stck-left-border" style="width: 8%;">NOMINAL</th>@endif
                            @endif
                        @endif

                        @if(in_array('stck_cetak_qty', $ringkasanColumns) || in_array('stck_cetak_nominal', $ringkasanColumns))
                            @if(in_array('stck_cetak_qty', $ringkasanColumns) && in_array('stck_cetak_nominal', $ringkasanColumns))
                                <th colspan="2" class="stck-group-header" style="width: 10%;">STCK CETAK</th>
                            @else
                                @if(in_array('stck_cetak_qty', $ringkasanColumns))<th class="stck-group-header" style="width: 5%;">QTY</th>@endif
                                @if(in_array('stck_cetak_nominal', $ringkasanColumns))<th class="stck-group-header" style="width: 8%;">NOMINAL</th>@endif
                            @endif
                        @endif

                        @if(in_array('mutasi', $ringkasanColumns))<th class="text-right" style="width: 7%;">MUTASI</th>@endif
                        @if(in_array('total_wajib', $ringkasanColumns))<th class="text-right" style="width: 9%;">TOTAL WAJIB</th>@endif
                        @if(in_array('total_masuk', $ringkasanColumns))<th class="text-right" style="width: 9%;">TOTAL MASUK</th>@endif
                        @if(in_array('sisa_uang', $ringkasanColumns))<th class="text-right" style="width: 9%;">SALDO</th>@endif
                    </tr>

                    @if((in_array('stck_manual_qty', $ringkasanColumns) && in_array('stck_manual_nominal', $ringkasanColumns)) ||
                        (in_array('stck_cetak_qty', $ringkasanColumns) && in_array('stck_cetak_nominal', $ringkasanColumns)))
                    <tr>
                        @if(in_array('no', $ringkasanColumns))<th></th>@endif
                        @if(in_array('tanggal', $ringkasanColumns))<th></th>@endif
                        @if(in_array('transfer', $ringkasanColumns))<th></th>@endif
                        @if(in_array('sisa_lama', $ringkasanColumns))<th></th>@endif
                        @if(in_array('total_faktur', $ringkasanColumns))<th></th>@endif

                        @if(in_array('stck_manual_qty', $ringkasanColumns) && in_array('stck_manual_nominal', $ringkasanColumns))
                            <th class="stck-sub-header stck-left-border" style="width: 5%;">QTY</th>
                            <th class="stck-sub-header" style="width: 5%;">NOMINAL</th>
                        @else
                            @if(in_array('stck_manual_qty', $ringkasanColumns))<th class="stck-sub-header stck-left-border"></th>@endif
                            @if(in_array('stck_manual_nominal', $ringkasanColumns))<th class="stck-sub-header"></th>@endif
                        @endif

                        @if(in_array('stck_cetak_qty', $ringkasanColumns) && in_array('stck_cetak_nominal', $ringkasanColumns))
                            <th class="stck-sub-header" style="width: 5%;">QTY</th>
                            <th class="stck-sub-header" style="width: 5%;">NOMINAL</th>
                        @else
                            @if(in_array('stck_cetak_qty', $ringkasanColumns))<th class="stck-sub-header"></th>@endif
                            @if(in_array('stck_cetak_nominal', $ringkasanColumns))<th class="stck-sub-header"></th>@endif
                        @endif

                        @if(in_array('mutasi', $ringkasanColumns))<th></th>@endif
                        @if(in_array('total_wajib', $ringkasanColumns))<th></th>@endif
                        @if(in_array('total_masuk', $ringkasanColumns))<th></th>@endif
                        @if(in_array('sisa_uang', $ringkasanColumns))<th></th>@endif
                    </tr>
                    @endif
                </thead>
                <tbody>
                    @php $counter = 1; @endphp

                    @foreach($rekapGroups as $rekapId => $items)
                        @php
                            $rk = $items->first()->rekapKeuangan;
                            if(!$rk) continue;

                            $stckManualQty = $rk->jumlahStcks && $rk->jumlahStcks->isNotEmpty()
                                ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'manual')->sum('qty')
                                : 0;
                            $stckManualNominal = $rk->jumlahStcks && $rk->jumlahStcks->isNotEmpty()
                                ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'manual')->sum('subtotal')
                                : 0;
                            $stckCetakQty = $rk->jumlahStcks && $rk->jumlahStcks->isNotEmpty()
                                ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'cetak')->sum('qty')
                                : 0;
                            $stckCetakNominal = $rk->jumlahStcks && $rk->jumlahStcks->isNotEmpty()
                                ? $rk->jumlahStcks->filter(fn($j) => $j->biayaStck && $j->biayaStck->jenis === 'cetak')->sum('subtotal')
                                : 0;

                            $totalFaktur = $rk->total_faktur ?? 0;
                            $mutasi = $rk->mutasi ?? 0;

                            $totalStck = $stckManualNominal + $stckCetakNominal;
                            $totalWajib = $totalFaktur + $totalStck + $mutasi;
                            $totalMasuk = ($rk->transfer ?? 0) + ($rk->sisa_lama ?? 0);
                            $sisaUang = $rk->sisa_uang ?? 0;
                            $sisaKurang = $rk->sisa_kurang ?? 0;

                            $isSisaKurang = $sisaKurang > 0;
                        @endphp
                        <tr>
                            @if(in_array('no', $ringkasanColumns))<td class="text-center">{{ $counter++ }}</td>@endif
                            @if(in_array('tanggal', $ringkasanColumns))<td class="text-center">{{ date('d/m/Y', strtotime($rk->tanggal ?? $rk->created_at)) }}</td>@endif
                            @if(in_array('transfer', $ringkasanColumns))
                                <td class="text-right">{{ number_format($rk->transfer ?? 0, 0, ',', '.') }}</td>
                            @endif
                            @if(in_array('sisa_lama', $ringkasanColumns))
                                <td class="text-right">{{ number_format($rk->sisa_lama ?? 0, 0, ',', '.') }}</td>
                            @endif
                            @if(in_array('total_faktur', $ringkasanColumns))
                                <td class="text-right">{{ number_format($totalFaktur, 0, ',', '.') }}</td>
                            @endif

                            @if(in_array('stck_manual_qty', $ringkasanColumns))
                                <td class="text-center">{{ number_format($stckManualQty, 0, ',', '.') }}</td>
                            @endif
                            @if(in_array('stck_manual_nominal', $ringkasanColumns))
                                <td class="text-right">{{ number_format($stckManualNominal, 0, ',', '.') }}</td>
                            @endif

                            @if(in_array('stck_cetak_qty', $ringkasanColumns))
                                <td class="text-center">{{ number_format($stckCetakQty, 0, ',', '.') }}</td>
                            @endif
                            @if(in_array('stck_cetak_nominal', $ringkasanColumns))
                                <td class="text-right">{{ number_format($stckCetakNominal, 0, ',', '.') }}</td>
                            @endif

                            @if(in_array('mutasi', $ringkasanColumns))
                                <td class="text-right {{ $mutasi < 0 ? 'sisa-kurang' : '' }}">
                                    {{ number_format($mutasi, 0, ',', '.') }}
                                </td>
                            @endif

                            @if(in_array('total_wajib', $ringkasanColumns))
                                <td class="text-right">{{ number_format($totalWajib, 0, ',', '.') }}</td>
                            @endif

                            @if(in_array('total_masuk', $ringkasanColumns))
                                <td class="text-right">{{ number_format($totalMasuk, 0, ',', '.') }}</td>
                            @endif

                            @if(in_array('sisa_uang', $ringkasanColumns))
                                <td class="text-right {{ $isSisaKurang ? 'sisa-kurang' : 'sisa-uang' }}">
                                    @if($isSisaKurang)
                                        (KURANG) {{ number_format($sisaKurang, 0, ',', '.') }}
                                    @else
                                        {{ number_format($sisaUang, 0, ',', '.') }}
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </div> <!-- END print-content -->

    <script>
        window.onload = function() {
            // Auto print jika diperlukan
            // window.print();
        }
    </script>
</body>
</html>
