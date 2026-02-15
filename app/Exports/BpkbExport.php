<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class BpkbExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $fakturs;
    protected $selectedColumns;
    protected $dealer;
    protected $title;

    // Label kolom
    protected $columnLabels = [
        'no' => 'NO',
        'nama' => 'NAMA PEMILIK',
        'kode_bpkb' => 'KODE BPKB',
        'no_bpkb' => 'NO BPKB',
        'no_polisi' => 'NO POLISI',
    ];

    // Lebar kolom (dalam karakter)
    protected $columnWidths = [
        'no' => 8,
        'nama' => 40,
        'kode_bpkb' => 15,
        'no_bpkb' => 25,
        'no_polisi' => 20,
    ];

    public function __construct($fakturs, $selectedColumns = null, $dealer = null, $title = null)
    {
        $this->fakturs = $fakturs;
        $this->selectedColumns = $selectedColumns ?? ['no', 'nama', 'kode_bpkb', 'no_bpkb', 'no_polisi'];
        $this->dealer = $dealer;
        $this->title = $title ?? 'Data BPKB';
    }

    /**
     * Title sheet
     */
    public function title(): string
    {
        return 'Data BPKB';
    }

    /**
     * Collection data
     */
    public function collection()
    {
        return $this->fakturs;
    }

    /**
     * Headers excel
     */
    public function headings(): array
    {
        $headings = [];
        foreach ($this->selectedColumns as $column) {
            $headings[] = $this->columnLabels[$column] ?? strtoupper($column);
        }
        return $headings;
    }

    /**
     * Mapping data per row
     */
    public function map($faktur): array
    {
        $row = [];

        foreach ($this->selectedColumns as $column) {
            switch ($column) {
                case 'no':
                    $row[] = ''; // akan diisi via AfterSheet
                    break;
                case 'nama':
                    $row[] = $faktur->nama_pemilik ?? '-';
                    break;
                case 'kode_bpkb':
                    $row[] = $faktur->wilayah->kode_bpkb ?? '-';
                    break;
                case 'no_bpkb':
                    $row[] = $faktur->bpkb->no_bpkb ?? '-';
                    break;
                case 'no_polisi':
                    $row[] = $faktur->stnk->no_polisi ?? '-';
                    break;
                default:
                    $row[] = '-';
                    break;
            }
        }

        return $row;
    }

    /**
     * Column widths
     */
    public function columnWidths(): array
    {
        $widths = [];
        $columnLetter = 'A';

        foreach ($this->selectedColumns as $column) {
            $widths[$columnLetter] = $this->columnWidths[$column] ?? 15;
            $columnLetter++;
        }

        return $widths;
    }

    /**
     * Styles untuk worksheet
     */
    public function styles(Worksheet $sheet)
    {
        $totalRows = $this->fakturs->count() + 1; // +1 untuk header
        $totalColumns = count($this->selectedColumns);

        if ($totalRows < 2) {
            return [];
        }

        // Konversi ke letter kolom
        $lastColumn = $this->getColumnLetter($totalColumns);

        // ===== STYLE HEADER =====
        $headerRange = 'A1:' . $lastColumn . '1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2F528F'] // Biru tua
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

        // Set tinggi header
        $sheet->getRowDimension(1)->setRowHeight(20);

        // ===== STYLE DATA =====
        $dataRange = 'A2:' . $lastColumn . $totalRows;
        $sheet->getStyle($dataRange)->applyFromArray([
            'font' => [
                'size' => 10
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        // Set alignment per kolom
        $colIndex = 1;
        foreach ($this->selectedColumns as $column) {
            $columnLetter = $this->getColumnLetter($colIndex);

            // Kolom nomor - center
            if ($column === 'no') {
                $sheet->getStyle($columnLetter . '2:' . $columnLetter . $totalRows)
                      ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            // Kolom kode_bpkb, no_bpkb, no_polisi - center
            if (in_array($column, ['kode_bpkb', 'no_bpkb', 'no_polisi'])) {
                $sheet->getStyle($columnLetter . '2:' . $columnLetter . $totalRows)
                      ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            // Kolom nama - left & wrap text
            if ($column === 'nama') {
                $sheet->getStyle($columnLetter . '2:' . $columnLetter . $totalRows)
                      ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)
                      ->setWrapText(true);
            }

            $colIndex++;
        }

        // Freeze pane
        $sheet->freezePane('A2');

        return [];
    }

    /**
     * Events untuk manipulasi tambahan
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $totalRows = $this->fakturs->count() + 1;
                $totalColumns = count($this->selectedColumns);
                $lastColumn = $this->getColumnLetter($totalColumns);

                // ===== ISI NOMOR URUT =====
                $colIndex = 1;
                foreach ($this->selectedColumns as $column) {
                    if ($column === 'no') {
                        $columnLetter = $this->getColumnLetter($colIndex);
                        for ($i = 0; $i < $this->fakturs->count(); $i++) {
                            $sheet->setCellValue($columnLetter . ($i + 2), $i + 1);
                        }
                    }
                    $colIndex++;
                }

                // ===== TAMBAHKAN INFO DEALER DI ATAS =====
                if ($this->dealer) {
                    // Insert 2 baris kosong di atas
                    $sheet->insertNewRowBefore(1, 3);

                    // Info dealer
                    $sheet->setCellValue('A1', 'DEALER: ' . strtoupper($this->dealer->nama_dealer ?? '-'));
                    $sheet->setCellValue('A2', 'ALAMAT: ' . ($this->dealer->alamat ?? '-'));
                    $sheet->setCellValue('A3', 'TANGGAL EXPORT: ' . date('d/m/Y H:i:s'));

                    // Merge cell untuk info dealer
                    $sheet->mergeCells('A1:' . $lastColumn . '1');
                    $sheet->mergeCells('A2:' . $lastColumn . '2');
                    $sheet->mergeCells('A3:' . $lastColumn . '3');

                    // Style info dealer
                    $sheet->getStyle('A1:A3')->getFont()->setBold(true)->setSize(11);
                    $sheet->getStyle('A1')->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('2F528F'));

                    // Geser header ke baris 4
                    $oldHeaderRange = 'A4:' . $lastColumn . '4';
                    $sheet->getStyle($oldHeaderRange)->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'size' => 11,
                            'color' => ['rgb' => 'FFFFFF']
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '2F528F']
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

                    // Geser data ke bawah
                    $totalRows += 3;
                }

                // ===== AUTO FILTER =====
                if ($totalRows > 4) {
                    $filterRange = 'A4:' . $lastColumn . '4';
                    $sheet->setAutoFilter($filterRange);
                }

                // ===== WRAP TEXT UNTUK HEADER =====
                $headerRow = $this->dealer ? 4 : 1;
                for ($col = 'A'; $col <= $lastColumn; $col++) {
                    $sheet->getStyle($col . $headerRow)->getAlignment()->setWrapText(true);
                }

                // ===== BORDER UNTUK SEMUA DATA =====
                $startRow = $this->dealer ? 4 : 1;
                $dataRange = 'A' . $startRow . ':' . $lastColumn . ($totalRows);
                $sheet->getStyle($dataRange)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            }
        ];
    }

    /**
     * Convert number ke column letter (A, B, C, ... AA, AB, etc)
     */
    private function getColumnLetter($index)
    {
        $letters = '';
        while ($index > 0) {
            $index--;
            $letters = chr(65 + ($index % 26)) . $letters;
            $index = floor($index / 26);
        }
        return $letters;
    }
}
