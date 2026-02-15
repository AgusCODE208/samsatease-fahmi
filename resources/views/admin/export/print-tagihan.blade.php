<!DOCTYPE html>
<html>
<head>
    <title>{{ $request->title }}</title>
    <meta name="robots" content="noindex,nofollow">

    <style>
        /* ===============================
           PRINT SETTING - DOT MATRIX OPTIMIZED
        =============================== */
        @media print {
            @page {
                size: 9.5in 11in;
                margin: 0.3cm 0.5cm;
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
            font-family: "Courier", monospace;
            font-size: 10px;
            line-height: 1.3;
            padding: 0;
            width: 9.5in;
            margin: 0 auto;
            font-weight: normal;
        }

        /* ===============================
           HEADER - DOT MATRIX SIMPLE
        =============================== */
        .header {
            text-align: center;
            margin-bottom: 5px;
            margin-top: 0;
        }

        .header h1 {
            font-size: 14px;
            margin: 0 0 3px 0;
            font-weight: normal;
            text-transform: uppercase;
        }

        .header .subtitle {
            font-size: 10px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-top: 2px;
            font-weight: normal;
        }

        /* ===============================
           TABLE - DOT MATRIX OPTIMIZED
        =============================== */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            table-layout: fixed;
            border: 1px solid #000;
        }

        th, td {
            border: 1px solid #000;
            padding: 2px 3px;
            height: auto;
            vertical-align: middle;
            overflow: hidden;
            white-space: nowrap;
        }

        th {
            text-align: center;
            font-weight: normal;
            font-size: 9px;
            border-bottom: 1px solid #000;
            text-transform: uppercase;
        }

        td {
            font-weight: normal;
        }

        /* LEBAR KOLOM - PROGRESIF 6%, WILAYAH TETAP 7% */
        th:nth-child(1), td:nth-child(1) { width: 3.5%; }  /* NO */
        th:nth-child(2), td:nth-child(2) { width: 13%; }  /* NAMA */
        th:nth-child(3), td:nth-child(3) { width: 7.5%; } /* NO POLISI */
        th:nth-child(4), td:nth-child(4) { width: 7.5%; } /* TYPE */
        th:nth-child(5), td:nth-child(5) { width: 7.5%; } /* NO MESIN */
        th:nth-child(6), td:nth-child(6) { width: 7%; }   /* PAJAK */
        th:nth-child(7), td:nth-child(7) { width: 6.5%; } /* ADM */
        th:nth-child(8), td:nth-child(8) { width: 6.5%; } /* JASA */
        th:nth-child(9), td:nth-child(9) { width: 6.5%; } /* STCK */
        th:nth-child(10), td:nth-child(10) { width: 8%; } /* TOTAL */
        th:nth-child(11), td:nth-child(11) { width: 6%; } /* PROGRESIF - diperkecil jadi 6% (sebelumnya 7%) */
        th:nth-child(12), td:nth-child(12) { width: 7%; } /* WILAYAH - tetap 7% biar muat */

        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .total-row td {
            font-weight: normal;
            border-top: 2px double #000;
            border-bottom: 1px solid #000;
        }

        /* ===============================
           SPACER
        =============================== */
        .spacer {
            height: 60px;
            width: 100%;
        }

        /* ===============================
           FOOTER TTD - DOT MATRIX SIMPLE
        =============================== */
        .footer {
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            font-weight: normal;
        }

        .footer .box {
            width: 48%;
            text-align: center;
            font-weight: normal;
        }

        .ttd-area {
            margin-top: 3px;
            margin-bottom: 3px;
        }

        .ttd-line {
            border-bottom: 1px solid #000;
            width: 40%;
            margin-left: auto;
            margin-right: auto;
            margin-top: 10px;
            margin-bottom: 3px;
        }

        .ttd-nama {
            font-weight: normal;
            margin-top: 2px;
            font-size: 10px;
        }

        .ttd-nip {
            font-size: 9px;
            font-weight: normal;
        }

        .footer-line {
            border-top: 1px solid #000;
            margin-top: 10px;
            padding-top: 3px;
            text-align: right;
            font-size: 8px;
            font-weight: normal;
        }

        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border: 1px solid #000;
            cursor: pointer;
            font-size: 11px;
            background: #f0f0f0 !important;
            z-index: 999;
            font-weight: normal;
        }
    </style>

    <script>
        window.onload = function () {
            window.print();
        };
        window.onafterprint = function () {
            window.close();
        };
    </script>
</head>

<body>

<button class="print-btn" onclick="window.print()">🖨️ CETAK</button>

<!-- ================= HEADER ================= -->
<div class="header">
    <h1>TANDA TERIMA PEMBAYARAN</h1>
    <div class="subtitle">
        DEALER : {{ optional($data->first()->faktur->dealer)->nama_dealer ?? '-' }}<br>
        PERIODE : {{ date('d F Y') }}
    </div>
</div>

<!-- ================= TABLE ================= -->
<table>
    <thead>
        <tr>
            <th>NO</th>
            <th>NAMA</th>
            <th>NO POLISI</th>
            <th>TYPE</th>
            <th>NO MESIN</th>
            <th>PAJAK</th>
            <th>ADM</th>
            <th>JASA</th>
            <th>STCK</th>
            <th>TOTAL</th>
            <th>PROGRESIF</th>
            <th>WILAYAH</th>
        </tr>
    </thead>
    <tbody>
        @php
            $no=1;
            $total_pajak = 0;
            $total_adm = 0;
            $total_jasa = 0;
            $total_stck = 0;
            $total_keseluruhan = 0;
        @endphp

        @foreach($data as $row)
        @php
            $f = $row->faktur;
            $p = $f->proses ?? null;

            $pajak = (int)($f->pajak ?? 0);
            $adm   = (int)(($p->adm1 ?? 0) + ($p->adm2 ?? 0));
            $jasa  = (int)($p->jasa ?? 0);
            $stck  = (int)($p->stck ?? 0);
            $total = (int)($row->total ?? 0);
            $prog  = (int)($row->progresif_nominal ?? 0);

            $total_pajak += $pajak;
            $total_adm += $adm;
            $total_jasa += $jasa;
            $total_stck += $stck;
            $total_keseluruhan += $total;

            $pajak_fmt = number_format($pajak, 0, ',', '.');
            $adm_fmt = number_format($adm, 0, ',', '.');
            $jasa_fmt = number_format($jasa, 0, ',', '.');
            $stck_fmt = number_format($stck, 0, ',', '.');
            $total_fmt = number_format($total, 0, ',', '.');
            $prog_fmt = $prog ? number_format($prog, 0, ',', '.') : '-';

            $nama = substr($f->nama_pemilik ?? '-', 0, 18);
            $no_polisi = substr($row->no_polisi ?? '-', 0, 8);
            $type = substr($f->type->nama_type ?? '-', 0, 8);
            $no_mesin = substr($f->no_mesin ?? '-', 0, 8);
            $wilayah = substr($f->wilayah->nama_wilayah ?? '-', 0, 5);
        @endphp
        <tr>
            <td class="text-center">{{ $no++ }}</td>
            <td class="text-left">{{ $nama }}</td>
            <td class="text-center">{{ $no_polisi }}</td>
            <td class="text-center">{{ $type }}</td>
            <td class="text-center">{{ $no_mesin }}</td>
            <td class="text-right">{{ $pajak_fmt }}</td>
            <td class="text-right">{{ $adm_fmt }}</td>
            <td class="text-right">{{ $jasa_fmt }}</td>
            <td class="text-right">{{ $stck_fmt }}</td>
            <td class="text-right">{{ $total_fmt }}</td>
            <td class="text-right">{{ $prog_fmt }}</td>
            <td class="text-center">{{ $wilayah }}</td>
        </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="5" class="text-right">TOTAL KESELURUHAN</td>
            <td class="text-right">{{ number_format($total_pajak, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($total_adm, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($total_jasa, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($total_stck, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($total_keseluruhan, 0, ',', '.') }}</td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table>

<!-- ================= SPACER ================= -->
<div class="spacer"></div>

<!-- ================= FOOTER TTD ================= -->
<div class="footer">
    <div class="box">
        <div class="ttd-area">
            <div class="ttd-line"></div>
        </div>
        HARIS RUSMANA<br>
        7750937327
    </div>

    <div class="box">
        <div class="ttd-area">
            <div class="ttd-line"></div>
        </div>
        {{ $request->nama_penerima ?? '_________________' }}<br>
        {{ $request->telp_penerima ?? '' }}
    </div>
</div>

</body>
</html>
