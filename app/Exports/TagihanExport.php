<?php

namespace App\Exports;

use App\Models\Stnk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TagihanExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle, WithEvents
{
    protected $data;
    protected $columns;
    protected $title;
    protected $dealer;
    protected $namaPenerima;
    protected $telpPenerima;
    protected $totals; // TAMBAH INI

    public function __construct($data, $columns, $title, $dealer = null, $namaPenerima = null, $telpPenerima = null)
    {
        $this->data = $data;
        $this->columns = $columns;
        $this->title = $title;
        $this->dealer = $dealer;
        $this->namaPenerima = $namaPenerima;
        $this->telpPenerima = $telpPenerima;
        $this->totals = $this->calculateTotals(); // HITUNG TOTALS DI SINI
    }

    private function calculateTotals()
    {
        $totals = [
            'pajak' => 0,
            'adm' => 0,
            'jasa' => 0,
            'stck' => 0,
            'total' => 0,
        ];

        foreach ($this->data as $row) {
            $faktur = $row->faktur;
            $proses = $faktur->proses ?? null;

            $totals['pajak'] += $faktur->pajak ?? 0;
            $totals['adm'] += ($proses->adm1 ?? 0) + ($proses->adm2 ?? 0);
            $totals['jasa'] += $proses->jasa ?? 0;
            $totals['stck'] += $proses->stck ?? 0;
            $totals['total'] += $row->total ?? 0;
        }

        return $totals;
    }

    public function collection()
    {
        $results = [];
        $i = 1;

        foreach ($this->data as $row) {
            $faktur = $row->faktur;
            $proses = $faktur->proses;
            $totalAdm = ($proses->adm1 ?? 0) + ($proses->adm2 ?? 0);

            $item = [];

            foreach ($this->columns as $column) {
                switch ($column) {
                    case 'no':
                        $item[] = $i++;
                        break;
                    case 'nama':
                        $item[] = $faktur->nama_pemilik ?? '-';
                        break;
                    case 'no_polisi':
                        $item[] = $row->no_polisi ?? '-';
                        break;
                    case 'type':
                        $item[] = $faktur->type->nama_type ?? '-';
                        break;
                    case 'no_mesin':
                        $item[] = $faktur->no_mesin ?? '-';
                        break;
                    case 'pajak':
                        $item[] = $faktur->pajak ?? 0;
                        break;
                    case 'adm':
                        $item[] = $totalAdm;
                        break;
                    case 'jasa':
                        $item[] = $proses->jasa ?? 0;
                        break;
                    case 'stck':
                        $item[] = $proses->stck ?? 0;
                        break;
                    case 'total':
                        $item[] = $row->total ?? 0;
                        break;
                    case 'progresif':
                        $item[] = $row->progresif_nominal ?? 0;
                        break;
                    case 'wilayah':
                        $item[] = $faktur->wilayah->nama_wilayah ?? '-';
                        break;
                }
            }

            $results[] = $item;
        }

        return collect($results);
    }

    public function headings(): array
    {
        $headings = [];
        $columnLabels = [
            'no' => 'NO',
            'nama' => 'NAMA',
            'no_polisi' => 'NO POLISI',
            'type' => 'TYPE',
            'no_mesin' => 'NO MESIN',
            'pajak' => 'PAJAK',
            'adm' => 'ADM',
            'jasa' => 'JASA',
            'stck' => 'STCK',
            'total' => 'TOTAL',
            'progresif' => 'PROGRESIF',
            'wilayah' => 'WILAYAH',
        ];

        foreach ($this->columns as $column) {
            $headings[] = $columnLabels[$column] ?? strtoupper($column);
        }

        return $headings;
    }

    public function title(): string
    {
        return 'Tagihan';
    }

    public function styles(Worksheet $sheet)
    {
        // Tidak perlu menghitung totals di sini lagi
        // Sudah dihitung di constructor
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $columns = $this->columns;
                $totalColumns = count($columns);
                $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalColumns);

                // =================== HEADER SECTION ===================

                // Set judul utama (row 1)
                $sheet->setCellValue('A1', 'TANDA TERIMA PEMBAYARAN');
                $sheet->mergeCells('A1:' . $lastColumn . '1');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                        'name' => 'Courier New',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ]
                ]);
                $sheet->getRowDimension(1)->setRowHeight(25);

                // Set subtitle (dealer dan periode) - row 2
                $dealerText = $this->dealer ? 'DEALER : ' . $this->dealer : 'DEALER : -';
                $periodeText = 'PERIODE : ' . date('d F Y');
                $subtitle = $dealerText . ' | ' . $periodeText;

                $sheet->setCellValue('A2', $subtitle);
                $sheet->mergeCells('A2:' . $lastColumn . '2');
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'size' => 9,
                        'name' => 'Courier New',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ]
                ]);
                $sheet->getRowDimension(2)->setRowHeight(20);

                // Add bottom border for subtitle
                $sheet->getStyle('A2:' . $lastColumn . '2')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DASHED);

                // =================== TABLE HEADERS ===================
                $headerRow = 3;

                // Set header values
                foreach ($columns as $colIndex => $column) {
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
                    $label = $this->headings()[$colIndex];
                    $sheet->setCellValue($colLetter . $headerRow, $label);
                }

                // Style untuk header
                $headerRange = 'A' . $headerRow . ':' . $lastColumn . $headerRow;
                $sheet->getStyle($headerRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 8,
                        'name' => 'Courier New',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ]
                    ]
                ]);
                $sheet->getRowDimension($headerRow)->setRowHeight(18);

                // =================== TABLE DATA ===================
                $startDataRow = $headerRow + 1;

                // Set data rows
                $collection = $this->collection();
                $rowNum = $startDataRow;

                foreach ($collection as $rowData) {
                    foreach ($columns as $colIndex => $column) {
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
                        $value = $rowData[$colIndex];
                        $sheet->setCellValue($colLetter . $rowNum, $value);

                        // Set alignment berdasarkan kolom
                        $alignment = Alignment::HORIZONTAL_LEFT; // default

                        if ($column == 'no' || $column == 'no_polisi' || $column == 'no_mesin' || $column == 'wilayah') {
                            $alignment = Alignment::HORIZONTAL_CENTER;
                        } elseif (in_array($column, ['pajak', 'adm', 'jasa', 'stck', 'total', 'progresif'])) {
                            $alignment = Alignment::HORIZONTAL_RIGHT;
                        }

                        $sheet->getStyle($colLetter . $rowNum)->getAlignment()->setHorizontal($alignment);
                    }

                    // Set border untuk row data
                    $rowRange = 'A' . $rowNum . ':' . $lastColumn . $rowNum;
                    $sheet->getStyle($rowRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $sheet->getRowDimension($rowNum)->setRowHeight(18);

                    $rowNum++;
                }

                // =================== TOTAL ROW ===================
                $totalRow = $rowNum;
                $sheet->setCellValue('A' . $totalRow, 'TOTAL KESELURUHAN');

                // Merge cells untuk teks "TOTAL KESELURUHAN"
                $textColumnsCount = 5; // NO, NAMA, NO POLISI, TYPE, NO MESIN
                $textEndCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($textColumnsCount);
                $sheet->mergeCells('A' . $totalRow . ':' . $textEndCol . $totalRow);

                // Set alignment untuk teks total
                $sheet->getStyle('A' . $totalRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Set nilai total untuk kolom angka
                $colIndex = 1;
                foreach ($columns as $column) {
                    if (in_array($column, ['pajak', 'adm', 'jasa', 'stck', 'total'])) {
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
                        $totalValue = $this->totals[$column] ?? 0;
                        $sheet->setCellValue($colLetter . $totalRow, $totalValue);
                    }
                    $colIndex++;
                }

                // Style untuk total row
                $totalRange = 'A' . $totalRow . ':' . $lastColumn . $totalRow;
                $sheet->getStyle($totalRange)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 8,
                        'name' => 'Courier New',
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ]
                    ]
                ]);
                $sheet->getRowDimension($totalRow)->setRowHeight(18);

                // =================== FOOTER SECTION ===================
                $footerRow = $totalRow + 3; // 3 baris kosong setelah total

                // Kolom kiri: Mengetahui
                $sheet->setCellValue('A' . $footerRow, 'Mengetahui,');
                $sheet->getStyle('A' . $footerRow)->getFont()->setSize(8)->setName('Courier New');

                // TTD kiri
                $ttdLeftRow = $footerRow + 4;
                $sheet->setCellValue('A' . $ttdLeftRow, '______________________');
                $sheet->getStyle('A' . $ttdLeftRow)->getFont()->setSize(8)->setName('Courier New');

                // Nama kiri
                $namaLeftRow = $ttdLeftRow + 1;
                $sheet->setCellValue('A' . $namaLeftRow, 'HARIS RUSMANA');
                $sheet->getStyle('A' . $namaLeftRow)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 8,
                        'name' => 'Courier New',
                    ]
                ]);

                // NIK kiri
                $nikLeftRow = $namaLeftRow + 1;
                $sheet->setCellValue('A' . $nikLeftRow, '7750937327');
                $sheet->getStyle('A' . $nikLeftRow)->getFont()->setSize(8)->setName('Courier New');

                // Kolom kanan: Yang Menerima
                $midPoint = floor($totalColumns / 2);
                $rightCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($midPoint + 1);

                $sheet->setCellValue($rightCol . $footerRow, 'Yang Menerima');
                $sheet->getStyle($rightCol . $footerRow)->getFont()->setSize(8)->setName('Courier New');
                $sheet->getStyle($rightCol . $footerRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // TTD kanan
                $sheet->setCellValue($rightCol . $ttdLeftRow, '______________________');
                $sheet->getStyle($rightCol . $ttdLeftRow)->getFont()->setSize(8)->setName('Courier New');
                $sheet->getStyle($rightCol . $ttdLeftRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Nama kanan
                $namaPenerima = $this->namaPenerima ?: '';
                $sheet->setCellValue($rightCol . $namaLeftRow, $namaPenerima);
                $sheet->getStyle($rightCol . $namaLeftRow)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 8,
                        'name' => 'Courier New',
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ]
                ]);

                // Telp kanan
                $telpPenerima = $this->telpPenerima ?: '';
                $sheet->setCellValue($rightCol . $nikLeftRow, $telpPenerima);
                $sheet->getStyle($rightCol . $nikLeftRow)->getFont()->setSize(8)->setName('Courier New');
                $sheet->getStyle($rightCol . $nikLeftRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // =================== FORMATTING NUMBERS ===================
                // Format angka dengan titik sebagai pemisah ribuan
                $numericColumns = ['pajak', 'adm', 'jasa', 'stck', 'total', 'progresif'];
                $startDataRow = 4; // Setelah header

                foreach ($columns as $colIndex => $column) {
                    if (in_array($column, $numericColumns)) {
                        $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);

                        // Format data rows
                        $dataRange = $colLetter . $startDataRow . ':' . $colLetter . ($totalRow - 1);
                        $sheet->getStyle($dataRange)->getNumberFormat()->setFormatCode('#,##0');

                        // Format total row
                        $sheet->getStyle($colLetter . $totalRow)->getNumberFormat()->setFormatCode('#,##0');
                    }
                }

                // =================== GLOBAL SETTINGS ===================
                // Set font untuk seluruh sheet
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Courier New')->setSize(8);

                // Auto size columns
                foreach (range('A', $lastColumn) as $columnID) {
                    $sheet->getColumnDimension($columnID)->setAutoSize(true);
                }

                // Set semua text ke hitam
                $sheet->getParent()->getDefaultStyle()->getFont()->getColor()->setARGB('FF000000');
            },
        ];
    }
}
