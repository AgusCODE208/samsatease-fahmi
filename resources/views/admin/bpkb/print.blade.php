<!DOCTYPE html>
<html>
<head>
    <title>TANDA TERIMA BPKB</title>

    <style>
        /* ===============================
           PRINT SETTING
        =============================== */
        @media print {
            @page {
                size: 9.5in 11in;
                margin: 0.5cm;
            }

            body {
                margin: 0 !important;
                padding: 0 !important;
            }

            .print-btn {
                display: none !important;
            }
        }

        * {
            color: #000 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        body {
            font-family: "Courier New", monospace;
            font-size: 9px;
            line-height: 1.3;
            padding: 15px; /* biar ga terlalu pinggir */
        }

        /* ===============================
           HEADER
        =============================== */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h1 {
            font-size: 14px;
            margin: 0;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .subtitle {
            font-size: 9px;
            border-bottom: 1px dashed #000;
            padding-bottom: 4px;
        }

        /* ===============================
           TABLE
        =============================== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        th, td {
            border: 1px solid #000;
            padding: 3px 4px;
            height: 18px;
            vertical-align: middle;
        }

        th {
            text-align: center;
            font-weight: bold;
        }

        .text-left { text-align: left; }
        .text-center { text-align: center; }

        tr {
            page-break-inside: avoid;
        }

        /* ===============================
           FOOTER
        =============================== */
        .footer-table {
            width: 100%;
            margin-top: 50px;
            font-size: 8px;
            border: none;
        }

        .footer-table td {
            border: none;
            vertical-align: top;
        }

        .ttd-line {
            padding-top: 35px;
        }

        /* ===============================
           BUTTON
        =============================== */
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 6px 12px;
            border: 1px solid #000;
            cursor: pointer;
            font-size: 11px;
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</head>

<body>

<button class="print-btn" onclick="window.print()">CETAK</button>

<!-- ================= HEADER ================= -->
<div class="header">
    <h1>TANDA TERIMA BPKB</h1>
    <div class="subtitle">
        DEALER : {{ $dealer->nama_dealer ?? '-' }} <br>
        TANGGAL : {{ date('d F Y') }}
    </div>
</div>

<!-- ================= TABLE ================= -->
<table>
    <thead>
        <tr>
            <th rowspan="2" width="5%">NO</th>
            <th rowspan="2" width="30%">NAMA PEMILIK</th>
            <th colspan="2" width="30%">NO BPKB</th>
            <th rowspan="2" width="20%">NO POLISI</th>
        </tr>
        <tr>
        </tr>
    </thead>
    <tbody>
        @forelse($fakturs as $index => $faktur)
            @php
                $bpkb   = $faktur->bpkb ?? null;
                $stnk   = $faktur->stnk ?? null;
                $wilayah = $faktur->wilayah ?? null;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-left">{{ $faktur->nama_pemilik ?? '-' }}</td>
                <td class="text-center">{{ $wilayah->kode_bpkb ?? '-' }}</td>
                <td class="text-center">{{ $bpkb->no_bpkb ?? '-' }}</td>
                <td class="text-center">{{ $stnk->no_polisi ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    TIDAK ADA DATA
                </td>
            </tr>
        @endforelse
    </tbody>
</table>


<!-- ================= FOOTER ================= -->
<table style="width:100%; margin-top:80px; font-size:9px; border:none;">
    <tr>
        <td style="width:60%; border:none;"></td>

        <td style="width:40%; border:none; text-align:right;">

            Bandung, {{ date('d F Y') }}

            <div style="margin-top:60px;">
                HARIS
            </div>

        </td>
    </tr>
</table>





</body>
</html>
