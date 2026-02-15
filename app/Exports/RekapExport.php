<?php

namespace App\Exports;

use App\Models\Faktur;
use App\Models\RekapKeuangan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class RekapExport implements WithMultipleSheets
{
    private $fakturData;
    private $rekapGroups;
    private $exportTables;
    private $fakturColumns;
    private $ringkasanColumns;
    private $title;

    public function __construct($fakturData, $rekapGroups, $exportTables, $fakturColumns, $ringkasanColumns, $title)
    {
        $this->fakturData = $fakturData;
        $this->rekapGroups = $rekapGroups;
        $this->exportTables = $exportTables;
        $this->fakturColumns = $fakturColumns;
        $this->ringkasanColumns = $ringkasanColumns;
        $this->title = $title;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Sheet 1: Data Faktur
        if (in_array('faktur', $this->exportTables) && $this->fakturData->isNotEmpty()) {
            $sheets[] = new FakturSheet(
                $this->fakturData,
                $this->fakturColumns,
                $this->title . ' - Data Faktur'
            );
        }

        // Sheet 2: Ringkasan Keuangan
        if (in_array('ringkasan', $this->exportTables) && $this->rekapGroups->isNotEmpty()) {
            $sheets[] = new RingkasanSheet(
                $this->rekapGroups,
                $this->ringkasanColumns,
                $this->title . ' - Ringkasan'
            );
        }

        return $sheets;
    }
}

class FakturSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private $fakturData;
    private $columns;
    private $title;

    public function __construct($fakturData, $columns, $title)
    {
        $this->fakturData = $fakturData;
        $this->columns = $columns;
        $this->title = $title;
    }

    public function title(): string
    {
        return 'Data Faktur';
    }

    public function headings(): array
    {
        $headings = [];
        $columnLabels = [
            'no' => 'NO',
            'nama' => 'NAMA PEMILIK',
            'dealer' => 'DEALER',
            'tahun' => 'TAHUN',
            'no_polisi' => 'NO POLISI',
            'type' => 'TYPE',
            'pajak' => 'PAJAK',
            'adm' => 'ADM',
            'tahun_acc' => 'TAHUN ACC',
            'wilayah' => 'WILAYAH',
            'wilayah_beranak' => 'WILAYAH²',
        ];

        foreach ($this->columns as $column) {
            if (isset($columnLabels[$column])) {
                $headings[] = $columnLabels[$column];
            }
        }

        return $headings;
    }

    public function collection()
    {
        $data = [];
        $totalPajak = 0;
        $totalAdm = 0;

        foreach ($this->fakturData as $index => $faktur) {
            // LOGIKA PAJAK: Prioritaskan dari STNK, jika tidak ada dari FAKTUR
            $pajak = $faktur->stnk ? $faktur->stnk->pajak : $faktur->pajak;
            // ADM2 LANGSUNG DARI FAKTUR (SAMA PERSIS DENGAN HTML PRINT)
            $adm2 = $faktur->adm2 ?? 0;

            $row = [];

            if (in_array('no', $this->columns)) {
                $row[] = $index + 1;
            }
            if (in_array('nama', $this->columns)) {
                $row[] = $faktur->nama_pemilik ?? '-';
            }
            if (in_array('dealer', $this->columns)) {
                $row[] = $faktur->dealer->nama_singkat ?? $faktur->dealer->nama_dealer ?? '-';
            }
            if (in_array('tahun', $this->columns)) {
                $row[] = $faktur->stnk->tahun ?? '-';
            }
            if (in_array('no_polisi', $this->columns)) {
                $row[] = $faktur->stnk->no_polisi ?? '-';
            }
            if (in_array('type', $this->columns)) {
                $row[] = $faktur->type->nama_type ?? '-';
            }
            if (in_array('pajak', $this->columns)) {
                $row[] = $pajak;
                $totalPajak += $pajak;
            }
            if (in_array('adm', $this->columns)) {
                $row[] = $adm2;
                $totalAdm += $adm2;
            }
            if (in_array('tahun_acc', $this->columns)) {
                $row[] = $faktur->stnk->tahun_acc ?? '-';
            }
            if (in_array('wilayah', $this->columns)) {
                $row[] = $faktur->wilayah->nama_wilayah ?? '-';
            }
            if (in_array('wilayah_beranak', $this->columns)) {
                $row[] = $faktur->wilayahBeranak->nama_wilayah_beranak ?? '-';
            }

            $data[] = $row;
        }

        // Add total rows
        if ($this->fakturData->isNotEmpty()) {
            // BUAT URUTAN KOLOM YANG SEBENARNYA
            $orderedColumns = [];
            $columnOrder = ['no', 'nama', 'dealer', 'tahun', 'type', 'no_polisi', 'pajak', 'adm', 'tahun_acc', 'wilayah', 'wilayah_beranak'];
            
            foreach ($columnOrder as $col) {
                if (in_array($col, $this->columns)) {
                    $orderedColumns[] = $col;
                }
            }
            
            // CARI POSISI KOLOM PAJAK DAN ADM
            $pajakPosition = array_search('pajak', $orderedColumns);
            $admPosition = array_search('adm', $orderedColumns);
            $totalColumns = count($orderedColumns);
            
            $totalKeseluruhan = $totalPajak + $totalAdm;
            
            // BARIS TOTAL (PAJAK + ADM)
            $totalRow = [];
            for ($i = 0; $i < $totalColumns; $i++) {
                if ($i < $pajakPosition) {
                    // Kolom SEBELUM PAJAK
                    if ($i == 0) {
                        $totalRow[] = 'TOTAL:';
                    } else {
                        $totalRow[] = '';
                    }
                } elseif ($i == $pajakPosition) {
                    // Kolom PAJAK
                    $totalRow[] = $totalPajak;
                } elseif ($i == $admPosition) {
                    // Kolom ADM
                    $totalRow[] = $totalAdm;
                } else {
                    // Kolom SETELAH ADM
                    $totalRow[] = '';
                }
            }
            $data[] = $totalRow;
            
            // BARIS GRAND TOTAL (PAJAK + ADM)
            $grandTotalRow = [];
            for ($i = 0; $i < $totalColumns; $i++) {
                if ($i < $pajakPosition) {
                    // Kolom SEBELUM PAJAK
                    if ($i == 0) {
                        $grandTotalRow[] = 'TOTAL KESELURUHAN:';
                    } else {
                        $grandTotalRow[] = '';
                    }
                } elseif ($i == $pajakPosition) {
                    // Kolom PAJAK - KOSONG
                    $grandTotalRow[] = '';
                } elseif ($i == $admPosition) {
                    // Kolom ADM - GRAND TOTAL
                    $grandTotalRow[] = $totalKeseluruhan;
                } else {
                    // Kolom SETELAH ADM - KOSONG
                    $grandTotalRow[] = '';
                }
            }
            $data[] = $grandTotalRow;
        }

        return collect($data);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // NO
            'B' => 25,  // NAMA
            'C' => 10,  // DEALER
            'D' => 8,   // TAHUN
            'E' => 15,  // NO POLISI
            'F' => 15,  // TYPE
            'G' => 15,  // PAJAK
            'H' => 15,  // ADM
            'I' => 10,  // TAHUN ACC
            'J' => 10,  // WILAYAH
            'K' => 15,  // WILAYAH BERANAK
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->fakturData->count() + 2; // +2 karena ada 2 baris total
        $lastColumn = Coordinate::stringFromColumnIndex(count($this->columns));

        // Style header
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0A5C8C']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Style total row (baris TOTAL)
        if ($this->fakturData->isNotEmpty()) {
            $totalRowIndex = $this->fakturData->count() + 2; // Baris setelah data
            $sheet->getStyle("A{$totalRowIndex}:{$lastColumn}{$totalRowIndex}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E8F4FF']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
        }

        // Style grand total row (baris TOTAL KESELURUHAN)
        if ($this->fakturData->isNotEmpty()) {
            $grandTotalRowIndex = $this->fakturData->count() + 3; // Baris setelah total row
            $sheet->getStyle("A{$grandTotalRowIndex}:{$lastColumn}{$grandTotalRowIndex}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D4EDDA']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
        }

        // Add borders to all cells
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Center align for all cells
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Left align for nama and type
        $leftColumns = ['nama', 'type'];
        foreach ($leftColumns as $col) {
            if (in_array($col, $this->columns)) {
                $colIndex = array_search($col, $this->columns) + 1;
                $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                      ->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            }
        }

        // Right align for currency columns
        if (in_array('pajak', $this->columns)) {
            $colIndex = array_search('pajak', $this->columns) + 1;
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                  ->applyFromArray([
                      'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                      'numberFormat' => ['formatCode' => '#,##0']
                  ]);
        }

        if (in_array('adm', $this->columns)) {
            $colIndex = array_search('adm', $this->columns) + 1;
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                  ->applyFromArray([
                      'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                      'numberFormat' => ['formatCode' => '#,##0']
                  ]);
        }

        // Center align for other columns
        $centerColumns = ['no', 'dealer', 'tahun', 'no_polisi', 'tahun_acc', 'wilayah', 'wilayah_beranak'];
        foreach ($centerColumns as $col) {
            if (in_array($col, $this->columns)) {
                $colIndex = array_search($col, $this->columns) + 1;
                $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                      ->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        }

        // Auto filter
        $sheet->setAutoFilter("A1:{$lastColumn}1");

        // Freeze header row
        $sheet->freezePane('A2');

        return [];
    }
}

class RingkasanSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    private $rekapGroups;
    private $columns;
    private $title;

    public function __construct($rekapGroups, $columns, $title)
    {
        $this->rekapGroups = $rekapGroups;
        $this->columns = $columns;
        $this->title = $title;
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function headings(): array
    {
        $headings = [];
        $columnLabels = [
            'no' => 'NO',
            'tanggal' => 'TANGGAL',
            'transfer' => 'TRANSFER',
            'sisa_lama' => 'SISA LAMA',
            'total_faktur' => 'TOTAL FAKTUR',
            'stck_manual_qty' => 'STCK MANUAL QTY',
            'stck_manual_nominal' => 'STCK MANUAL NOMINAL',
            'stck_cetak_qty' => 'STCK CETAK QTY',
            'stck_cetak_nominal' => 'STCK CETAK NOMINAL',
            'mutasi' => 'MUTASI',
            'total_wajib' => 'TOTAL WAJIB',
            'total_masuk' => 'TOTAL MASUK',
            'sisa_uang' => 'SALDO',
        ];

        foreach ($this->columns as $column) {
            if (isset($columnLabels[$column])) {
                $headings[] = $columnLabels[$column];
            }
        }

        return $headings;
    }

    public function collection()
    {
        $data = [];
        $grandTotals = [
            'transfer' => 0, 'sisa_lama' => 0, 'total_faktur' => 0,
            'stck_manual_qty' => 0, 'stck_manual_nominal' => 0,
            'stck_cetak_qty' => 0, 'stck_cetak_nominal' => 0,
            'mutasi' => 0, 'total_wajib' => 0, 'total_masuk' => 0,
            'sisa_uang' => 0, 'sisa_kurang' => 0
        ];

        $counter = 1;

        foreach ($this->rekapGroups as $rekapId => $items) {
            $rk = $items->first()->rekapKeuangan;
            if (!$rk) continue;

            // HITUNG STCK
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

            // TOTAL FAKTUR
            $totalFaktur = $rk->total_faktur ?? 0;
            $mutasi = $rk->mutasi ?? 0;

            // PERHITUNGAN
            $totalStck = $stckManualNominal + $stckCetakNominal;
            $totalWajib = $totalFaktur + $totalStck + $mutasi;
            $totalMasuk = ($rk->transfer ?? 0) + ($rk->sisa_lama ?? 0);
            $sisaUang = $rk->sisa_uang ?? 0;
            $sisaKurang = $rk->sisa_kurang ?? 0;

            // Untuk Excel, tampilkan negatif jika ada sisa kurang
            $displaySisa = $sisaKurang > 0 ? -$sisaKurang : $sisaUang;

            // Update grand totals
            $grandTotals['transfer'] += $rk->transfer ?? 0;
            $grandTotals['sisa_lama'] += $rk->sisa_lama ?? 0;
            $grandTotals['total_faktur'] += $totalFaktur;
            $grandTotals['stck_manual_qty'] += $stckManualQty;
            $grandTotals['stck_manual_nominal'] += $stckManualNominal;
            $grandTotals['stck_cetak_qty'] += $stckCetakQty;
            $grandTotals['stck_cetak_nominal'] += $stckCetakNominal;
            $grandTotals['mutasi'] += $mutasi;
            $grandTotals['total_wajib'] += $totalWajib;
            $grandTotals['total_masuk'] += $totalMasuk;
            $grandTotals['sisa_uang'] += $sisaUang;
            $grandTotals['sisa_kurang'] += $sisaKurang;

            // Build row based on selected columns
            $row = [];

            if (in_array('no', $this->columns)) {
                $row[] = $counter++;
            }
            if (in_array('tanggal', $this->columns)) {
                $row[] = date('d/m/Y', strtotime($rk->tanggal ?? $rk->created_at));
            }
            if (in_array('transfer', $this->columns)) {
                $row[] = $rk->transfer ?? 0;
            }
            if (in_array('sisa_lama', $this->columns)) {
                $row[] = $rk->sisa_lama ?? 0;
            }
            if (in_array('total_faktur', $this->columns)) {
                $row[] = $totalFaktur;
            }
            if (in_array('stck_manual_qty', $this->columns)) {
                $row[] = $stckManualQty;
            }
            if (in_array('stck_manual_nominal', $this->columns)) {
                $row[] = $stckManualNominal;
            }
            if (in_array('stck_cetak_qty', $this->columns)) {
                $row[] = $stckCetakQty;
            }
            if (in_array('stck_cetak_nominal', $this->columns)) {
                $row[] = $stckCetakNominal;
            }
            if (in_array('mutasi', $this->columns)) {
                $row[] = $mutasi;
            }
            if (in_array('total_wajib', $this->columns)) {
                $row[] = $totalWajib;
            }
            if (in_array('total_masuk', $this->columns)) {
                $row[] = $totalMasuk;
            }
            if (in_array('sisa_uang', $this->columns)) {
                $row[] = $displaySisa;
            }

            $data[] = $row;
        }

        // Add grand total row
        if ($this->rekapGroups->isNotEmpty()) {
            $totalRow = [];

            // Buat urutan kolom
            $orderedColumns = [];
            $columnOrder = ['no', 'tanggal', 'transfer', 'sisa_lama', 'total_faktur', 
                           'stck_manual_qty', 'stck_manual_nominal', 
                           'stck_cetak_qty', 'stck_cetak_nominal',
                           'mutasi', 'total_wajib', 'total_masuk', 'sisa_uang'];
            
            foreach ($columnOrder as $col) {
                if (in_array($col, $this->columns)) {
                    $orderedColumns[] = $col;
                }
            }

            foreach ($orderedColumns as $col) {
                if ($col == 'no') {
                    $totalRow[] = '';
                } elseif ($col == 'tanggal') {
                    $totalRow[] = 'GRAND TOTAL';
                } elseif ($col == 'transfer') {
                    $totalRow[] = $grandTotals['transfer'];
                } elseif ($col == 'sisa_lama') {
                    $totalRow[] = $grandTotals['sisa_lama'];
                } elseif ($col == 'total_faktur') {
                    $totalRow[] = $grandTotals['total_faktur'];
                } elseif ($col == 'stck_manual_qty') {
                    $totalRow[] = $grandTotals['stck_manual_qty'];
                } elseif ($col == 'stck_manual_nominal') {
                    $totalRow[] = $grandTotals['stck_manual_nominal'];
                } elseif ($col == 'stck_cetak_qty') {
                    $totalRow[] = $grandTotals['stck_cetak_qty'];
                } elseif ($col == 'stck_cetak_nominal') {
                    $totalRow[] = $grandTotals['stck_cetak_nominal'];
                } elseif ($col == 'mutasi') {
                    $totalRow[] = $grandTotals['mutasi'];
                } elseif ($col == 'total_wajib') {
                    $totalRow[] = $grandTotals['total_wajib'];
                } elseif ($col == 'total_masuk') {
                    $totalRow[] = $grandTotals['total_masuk'];
                } elseif ($col == 'sisa_uang') {
                    $totalSisa = $grandTotals['sisa_kurang'] > 0 ?
                                 -$grandTotals['sisa_kurang'] :
                                 $grandTotals['sisa_uang'];
                    $totalRow[] = $totalSisa;
                }
            }

            $data[] = $totalRow;
        }

        return collect($data);
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // NO
            'B' => 12,  // TANGGAL
            'C' => 15,  // TRANSFER
            'D' => 15,  // SISA LAMA
            'E' => 15,  // TOTAL FAKTUR
            'F' => 12,  // STCK MANUAL QTY
            'G' => 15,  // STCK MANUAL NOMINAL
            'H' => 12,  // STCK CETAK QTY
            'I' => 15,  // STCK CETAK NOMINAL
            'J' => 15,  // MUTASI
            'K' => 15,  // TOTAL WAJIB
            'L' => 15,  // TOTAL MASUK
            'M' => 15,  // SISA UANG
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->rekapGroups->count() + 2; // +2 karena header + grand total
        $lastColumn = Coordinate::stringFromColumnIndex(count($this->columns));

        // Style header
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0E7C4A']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Style grand total row
        if ($this->rekapGroups->isNotEmpty()) {
            $grandTotalRowIndex = $this->rekapGroups->count() + 2; // Baris setelah data
            $sheet->getStyle("A{$grandTotalRowIndex}:{$lastColumn}{$grandTotalRowIndex}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D4EDDA']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
        }

        // Add borders to all cells
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Center align for all cells
        $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Left align for tanggal
        if (in_array('tanggal', $this->columns)) {
            $colIndex = array_search('tanggal', $this->columns) + 1;
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                  ->getAlignment()
                  ->setHorizontal(Alignment::HORIZONTAL_LEFT);
        }

        // Center align for QTY columns
        $qtyColumns = ['stck_manual_qty', 'stck_cetak_qty'];
        foreach ($qtyColumns as $col) {
            if (in_array($col, $this->columns)) {
                $colIndex = array_search($col, $this->columns) + 1;
                $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                      ->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
        }

        // Right align for currency columns
        $currencyColumns = [
            'transfer', 'sisa_lama', 'total_faktur',
            'stck_manual_nominal', 'stck_cetak_nominal',
            'mutasi', 'total_wajib', 'total_masuk', 'sisa_uang'
        ];

        foreach ($currencyColumns as $col) {
            if (in_array($col, $this->columns)) {
                $colIndex = array_search($col, $this->columns) + 1;
                $colLetter = Coordinate::stringFromColumnIndex($colIndex);
                $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                      ->applyFromArray([
                          'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                          'numberFormat' => ['formatCode' => '#,##0']
                      ]);
            }
        }

        // Center align for NO column
        if (in_array('no', $this->columns)) {
            $colIndex = array_search('no', $this->columns) + 1;
            $colLetter = Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getStyle("{$colLetter}2:{$colLetter}{$lastRow}")
                  ->getAlignment()
                  ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Auto filter
        $sheet->setAutoFilter("A1:{$lastColumn}1");

        // Freeze header row
        $sheet->freezePane('A2');

        return [];
    }
}