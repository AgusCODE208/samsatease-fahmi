<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapExport;
use App\Exports\TagihanExport;
use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Faktur;
use App\Models\Kategori;
use App\Models\RekapKeuangan;
use App\Models\Stnk;
use App\Models\Wilayah;
use App\Models\WilayahBeranak;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * =========================
     * HALAMAN EXPORT REKAP - TAMPILKAN SEMUA FAKTUR
     * =========================
     */
    public function rekap(Request $request)
    {
        // =========================
        // QUERY FAKTUR - TAMPILKAN SEMUA (TANPA FILTER REKAP)
        // =========================
        $query = Faktur::with([
            'dealer',
            'type',
            'wilayah.kategori',
            'wilayahBeranak',
            'proses',
            'stnk',
            'rekapKeuangan.jumlahStcks.biayaStck'
        ]);

        // =========================
        // FILTER PENCARIAN
        // =========================
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                  ->orWhere('no_mesin', 'like', "%{$search}%")
                  ->orWhereHas('stnk', function($q2) use ($search) {
                      $q2->where('no_polisi', 'like', "%{$search}%");
                  })
                  ->orWhereHas('dealer', function($q2) use ($search) {
                      $q2->where('nama_dealer', 'like', "%{$search}%")
                         ->orWhere('nama_singkat', 'like', "%{$search}%");
                  });
            });
        }

        // =========================
        // FILTER TANGGAL RANGE
        // =========================
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereHas('rekapKeuangan', function ($q) use ($request) {
                $q->whereBetween('tanggal', [
                    $request->start_date,
                    $request->end_date
                ]);
            });
        }

        // =========================
        // FILTER KATEGORI
        // =========================
        if ($request->filled('kategori_id')) {
            $query->whereHas('wilayah', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            });
        }

        // =========================
        // FILTER WILAYAH
        // =========================
        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }

        // =========================
        // FILTER WILAYAH BERANAK
        // =========================
        if ($request->filled('wilayah_beranak_id')) {
            $query->where('wilayah_beranak_id', $request->wilayah_beranak_id);
        }

        // =========================
        // FILTER STATUS REKAP (ADA/TIDAK ADA REKAP KEUANGAN)
        // =========================
        if ($request->filled('status_rekap')) {
            switch ($request->status_rekap) {
                case 'sudah_rekap':
                    $query->whereNotNull('rekap_keuangan_id');
                    break;
                case 'belum_rekap':
                    $query->whereNull('rekap_keuangan_id');
                    break;
            }
        }

        // =========================
        // FILTER STATUS EXPORT/PRINT (BERDASARKAN REKAP KEUANGAN)
        // =========================
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'belum_export':
                    $query->whereHas('rekapKeuangan', fn($q) => $q->whereNull('exported_at'));
                    break;
                case 'sudah_export':
                    $query->whereHas('rekapKeuangan', fn($q) => $q->whereNotNull('exported_at'));
                    break;
                case 'belum_print':
                    $query->whereHas('rekapKeuangan', fn($q) => $q->whereNull('printed_at'));
                    break;
                case 'sudah_print':
                    $query->whereHas('rekapKeuangan', fn($q) => $q->whereNotNull('printed_at'));
                    break;
            }
        }

        // =========================
        // HITUNG UNTUK QUICK STATS
        // =========================
        $belumExportCount = Faktur::whereHas('rekapKeuangan', fn($q) => $q->whereNull('exported_at'))->count();
        $belumPrintCount = Faktur::whereHas('rekapKeuangan', fn($q) => $q->whereNull('printed_at'))->count();

        // =========================
        // PAGINATION - 50 ITEMS PER PAGE
        // =========================
        $data = $query->orderBy('created_at', 'desc')->paginate(50)->withQueryString();

        // =========================
        // QUERY UNTUK RINGKASAN - HANYA YANG SUDAH DIREKAP
        // =========================
        $rekapQuery = Faktur::with([
            'dealer',
            'type',
            'wilayah.kategori',
            'wilayahBeranak',
            'proses',
            'stnk',
            'rekapKeuangan.jumlahStcks.biayaStck'
        ])->whereNotNull('rekap_keuangan_id'); // HANYA YANG SUDAH DIREKAP

        // TERAPKAN FILTER YANG SAMA (KECUALI STATUS REKAP)
        if ($request->filled('search')) {
            $search = $request->search;
            $rekapQuery->where(function($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                  ->orWhere('no_mesin', 'like', "%{$search}%")
                  ->orWhereHas('stnk', fn($q2) => $q2->where('no_polisi', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $rekapQuery->whereHas('rekapKeuangan', fn($q) => $q->whereBetween('tanggal', [$request->start_date, $request->end_date]));
        }

        if ($request->filled('kategori_id')) {
            $rekapQuery->whereHas('wilayah', fn($q) => $q->where('kategori_id', $request->kategori_id));
        }

        if ($request->filled('wilayah_id')) {
            $rekapQuery->where('wilayah_id', $request->wilayah_id);
        }

        if ($request->filled('wilayah_beranak_id')) {
            $rekapQuery->where('wilayah_beranak_id', $request->wilayah_beranak_id);
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'belum_export':
                    $rekapQuery->whereHas('rekapKeuangan', fn($q) => $q->whereNull('exported_at'));
                    break;
                case 'sudah_export':
                    $rekapQuery->whereHas('rekapKeuangan', fn($q) => $q->whereNotNull('exported_at'));
                    break;
                case 'belum_print':
                    $rekapQuery->whereHas('rekapKeuangan', fn($q) => $q->whereNull('printed_at'));
                    break;
                case 'sudah_print':
                    $rekapQuery->whereHas('rekapKeuangan', fn($q) => $q->whereNotNull('printed_at'));
                    break;
            }
        }

        $allFaktur = $rekapQuery->get();

        // GROUP BY REKAP_KEUANGAN_ID
        $rekapGroups = $allFaktur->filter(fn($f) => $f->rekapKeuangan)
                                ->groupBy('rekap_keuangan_id');

        // =========================
        // DATA UNTUK FILTER DROPDOWN
        // =========================
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        // =========================
        // FILTER WILAYAH BERANAK - DYNAMIC DEPENDENT
        // =========================
        $wilayahBeranaksForFilter = collect();
        if ($request->filled('wilayah_id')) {
            $wilayahBeranaksForFilter = WilayahBeranak::where('wilayah_id', $request->wilayah_id)
                ->orderBy('nama_wilayah_beranak')
                ->get();
        }

        // Status labels untuk display
        $statusLabels = [
            'belum_export' => 'Belum Export',
            'sudah_export' => 'Sudah Export',
            'belum_print' => 'Belum Print',
            'sudah_print' => 'Sudah Print'
        ];
        
        $statusRekapLabels = [
            'belum_rekap' => 'Belum Masuk Rekap',
            'sudah_rekap' => 'Sudah Masuk Rekap'
        ];

        return view('admin.export.rekap', compact(
            'data',
            'rekapGroups',
            'kategoris',
            'wilayahs',
            'wilayahBeranaksForFilter',
            'statusLabels',
            'statusRekapLabels',
            'belumExportCount',
            'belumPrintCount'
        ));
    }

    /**
     * =========================
     * GET WILAYAH BERANAK UNTUK FILTER (AJAX)
     * =========================
     */
    public function getWilayahBeranakForExport(Request $request)
    {
        $wilayahId = $request->wilayah_id;

        if (!$wilayahId) {
            return response()->json(['wilayahBeranaks' => []]);
        }

        $data = WilayahBeranak::where('wilayah_id', $wilayahId)
            ->orderBy('nama_wilayah_beranak')
            ->get(['id', 'nama_wilayah_beranak as nama']);

        return response()->json([
            'wilayahBeranaks' => $data
        ]);
    }

    /**
     * =========================
     * Export ke Excel - DENGAN LOGIKA PRINTED/EXPORTED YANG BENAR
     * =========================
     */
    public function exportExcel(Request $request)
    {
        $request->validate([
            'export_tables' => 'required|array|min:1',
            'export_tables.*' => 'in:faktur,ringkasan',
            'selected_ids' => 'required|json',
            'selected_rekap_ids' => 'nullable|json',
        ]);

        // Decode selected IDs
        $selectedFakturIds = json_decode($request->selected_ids, true) ?? [];
        $selectedRekapIds = json_decode($request->selected_rekap_ids ?? '[]', true) ?? [];

        // Validasi pilihan tabel
        if (in_array('faktur', $request->export_tables) && empty($selectedFakturIds)) {
            return back()->with('error', 'Pilih minimal 1 data faktur untuk tabel Faktur');
        }

        if (in_array('ringkasan', $request->export_tables) && empty($selectedRekapIds)) {
            return back()->with('error', 'Pilih minimal 1 data rekap untuk tabel Ringkasan');
        }

        // =========================
        // QUERY FAKTUR YANG DIPILIH
        // =========================
        $fakturQuery = Faktur::with([
            'dealer',
            'type',
            'wilayah',
            'wilayahBeranak',
            'proses',
            'stnk',
            'rekapKeuangan'
        ]);

        if (!empty($selectedFakturIds)) {
            $fakturQuery->whereIn('id', $selectedFakturIds);
        }

        // Filter tanggal jika ada
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $fakturQuery->whereHas('rekapKeuangan', function ($q) use ($request) {
                $q->whereBetween('tanggal', [
                    $request->start_date,
                    $request->end_date
                ]);
            });
        }

        $fakturData = $fakturQuery->get();

        // GROUP BY REKAP_ID
        $rekapGroups = $fakturData->filter(fn($f) => $f->rekapKeuangan)
                                ->groupBy('rekap_keuangan_id')
                                ->filter(function($items, $rekapId) use ($selectedRekapIds) {
                                    return in_array($rekapId, $selectedRekapIds);
                                });

        // =========================
        // UPDATE STATUS EXPORTED - LOGIKA YANG BENAR
        // =========================
        $exportTables = $request->export_tables ?? [];
        
        // KASUS 1: HANYA FAKTUR
        if (in_array('faktur', $exportTables) && !in_array('ringkasan', $exportTables)) {
            // Update exported_at di tabel FAKTUR
            Faktur::whereIn('id', $selectedFakturIds)->update(['exported_at' => now()]);
        }
        
        // KASUS 2: HANYA RINGKASAN
        elseif (in_array('ringkasan', $exportTables) && !in_array('faktur', $exportTables)) {
            // Update exported_at di tabel REKAP_KEUANGAN
            RekapKeuangan::whereIn('id', $selectedRekapIds)->update(['exported_at' => now()]);
        }
        
        // KASUS 3: KEDUANYA DIPILIH - UPDATE DI REKAP_KEUANGAN
        elseif (in_array('faktur', $exportTables) && in_array('ringkasan', $exportTables)) {
            // Update exported_at di tabel REKAP_KEUANGAN (sebagai master)
            RekapKeuangan::whereIn('id', $selectedRekapIds)->update(['exported_at' => now()]);
        }

        // =========================
        // EXPORT KE EXCEL
        // =========================
        $export = new RekapExport(
            $fakturData,
            $rekapGroups,
            $request->export_tables ?? ['faktur', 'ringkasan'],
            $request->faktur_columns ?? [],
            $request->ringkasan_columns ?? [],
            $request->title ?? 'Rekap Keuangan'
        );

        $fileName = 'rekap-keuangan-' . date('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download($export, $fileName);
    }

    /**
     * =========================
     * Print rekap - DENGAN LOGIKA PRINTED/EXPORTED YANG BENAR
     * =========================
     */
    public function print(Request $request)
    {
        // Validasi
        $request->validate([
            'selected_ids' => 'required|json',
            'selected_rekap_ids' => 'nullable|json',
            'export_tables' => 'required|array|min:1',
            'export_tables.*' => 'in:faktur,ringkasan',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'title' => 'nullable|string|max:255',
            'faktur_columns' => 'nullable|array',
            'ringkasan_columns' => 'nullable|array',
        ]);

        // Decode JSON
        $selectedFakturIds = json_decode($request->selected_ids, true) ?? [];
        $selectedRekapIds = json_decode($request->selected_rekap_ids ?? '[]', true) ?? [];

        // Validasi pilihan
        if (in_array('faktur', $request->export_tables) && empty($selectedFakturIds)) {
            return back()->with('error', 'Pilih minimal 1 data faktur untuk tabel Faktur');
        }

        if (in_array('ringkasan', $request->export_tables) && empty($selectedRekapIds)) {
            return back()->with('error', 'Pilih minimal 1 data rekap untuk tabel Ringkasan');
        }

        // =========================
        // QUERY FAKTUR YANG DIPILIH
        // =========================
        $fakturQuery = Faktur::with([
            'dealer',
            'type',
            'wilayah',
            'wilayahBeranak',
            'proses',
            'stnk',
            'rekapKeuangan'
        ]);

        if (!empty($selectedFakturIds)) {
            $fakturQuery->whereIn('id', $selectedFakturIds);
        }

        // Filter tanggal jika ada
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $fakturQuery->whereHas('rekapKeuangan', function ($q) use ($request) {
                $q->whereBetween('tanggal', [
                    $request->start_date,
                    $request->end_date
                ]);
            });
        }

        $fakturData = $fakturQuery->get();

        // GROUP BY REKAP_KEUANGAN_ID
        $rekapGroups = $fakturData->filter(fn($f) => $f->rekapKeuangan)
                                ->groupBy('rekap_keuangan_id')
                                ->filter(function($items, $rekapId) use ($selectedRekapIds) {
                                    return in_array($rekapId, $selectedRekapIds);
                                });

        // =========================
        // UPDATE STATUS PRINTED - LOGIKA YANG BENAR
        // =========================
        $exportTables = $request->export_tables ?? [];
        
        // KASUS 1: HANYA FAKTUR
        if (in_array('faktur', $exportTables) && !in_array('ringkasan', $exportTables)) {
            // Update printed_at di tabel FAKTUR
            Faktur::whereIn('id', $selectedFakturIds)->update(['printed_at' => now()]);
        }
        
        // KASUS 2: HANYA RINGKASAN
        elseif (in_array('ringkasan', $exportTables) && !in_array('faktur', $exportTables)) {
            // Update printed_at di tabel REKAP_KEUANGAN
            RekapKeuangan::whereIn('id', $selectedRekapIds)->update(['printed_at' => now()]);
        }
        
        // KASUS 3: KEDUANYA DIPILIH - UPDATE DI REKAP_KEUANGAN
        elseif (in_array('faktur', $exportTables) && in_array('ringkasan', $exportTables)) {
            // Update printed_at di tabel REKAP_KEUANGAN (sebagai master)
            RekapKeuangan::whereIn('id', $selectedRekapIds)->update(['printed_at' => now()]);
        }

        // Kirim data ke view print
        return view('admin.export.print-rekap', [
            'fakturData' => $fakturData,
            'rekapGroups' => $rekapGroups,
            'exportTables' => $request->export_tables ?? ['faktur', 'ringkasan'],
            'fakturColumns' => $request->faktur_columns ?? [],
            'ringkasanColumns' => $request->ringkasan_columns ?? [],
            'title' => $request->title ?? 'Rekap Keuangan'
        ]);
    }
    
    /**
     * =========================
     * HALAMAN TAGIHAN - DENGAN PAGINATION
     * =========================
     */
    public function tagihan(Request $request)
    {
        $dealers = Dealer::withCount([
                'fakturs',
                'fakturs as belum_diproses_count' => function ($query) {
                    $query->whereHas('stnk', function ($q) {
                        $q->whereNull('printed_at')->whereNull('exported_at');
                    });
                },
                'fakturs as sudah_print_count' => function ($query) {
                    $query->whereHas('stnk', function ($q) {
                        $q->whereNotNull('printed_at')->whereNull('exported_at');
                    });
                },
                'fakturs as sudah_export_count' => function ($query) {
                    $query->whereHas('stnk', function ($q) {
                        $q->whereNotNull('exported_at');
                    });
                }
            ])
            ->orderBy('nama_dealer')
            ->get();

        // ❗ WAJIB PILIH DEALER - Tampilkan form pilih dealer
        if (!$request->dealer_id) {
            return view('admin.export.tagihan', [
                'data' => collect(),
                'dealers' => $dealers,
                'selectedDealer' => null,
                'stats' => [
                    'total' => 0,
                    'belum' => 0,
                    'printed' => 0,
                    'exported' => 0
                ],
                'totals' => [
                    'total_pajak' => 0,
                    'total_adm' => 0,
                    'total_jasa' => 0,
                    'total_stck' => 0,
                    'total_total' => 0,
                    'total_progresif' => 0
                ]
            ]);
        }

        $selectedDealer = Dealer::find($request->dealer_id);

        $query = Stnk::with([
                'faktur.type',
                'faktur.dealer',
                'faktur.wilayah',
                'faktur.proses'
            ])
            ->whereHas('faktur', function ($q) use ($request) {
                $q->where('dealer_id', $request->dealer_id);
            })

            // 🔍 SEARCH
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($query) use ($request) {
                    $query->where('no_polisi', 'like', '%' . $request->search . '%')
                        ->orWhereHas('faktur', function ($q) use ($request) {
                            $q->where('nama_pemilik', 'like', '%' . $request->search . '%');
                        });
                });
            })

            // 📅 FILTER TANGGAL
            ->when($request->start_date && $request->end_date, function ($q) use ($request) {
                $q->whereBetween('created_at', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]);
            })

            // 🔄 FILTER STATUS
            ->when($request->status, function ($q) use ($request) {
                if ($request->status == 'belum') {
                    $q->whereNull('printed_at')->whereNull('exported_at');
                } elseif ($request->status == 'printed') {
                    $q->whereNotNull('printed_at')->whereNull('exported_at');
                } elseif ($request->status == 'exported') {
                    $q->whereNotNull('exported_at');
                } elseif ($request->status == 'all') {
                    // Tampilkan semua
                }
            }, function ($q) {
                // Default: tampilkan yang belum diproses
                $q->whereNull('printed_at')->whereNull('exported_at');
            })

            ->orderBy('created_at', 'desc');

        // ✅ PAGINATION - 20 ITEMS PER PAGE
        $data = $query->paginate(20)->withQueryString();

        // ============ PERBAIKAN: HITUNG TOTAL UNTUK HALAMAN INI ============
        $totals = [
            'total_pajak' => 0,      // PAJAK DARI STNK
            'total_adm' => 0,
            'total_jasa' => 0,
            'total_stck' => 0,
            'total_total' => 0,
            'total_progresif' => 0
        ];

        foreach ($data as $item) {
            $faktur = $item->faktur;
            $proses = $faktur->proses ?? null;

            // ✅ AMBIL PAJAK DARI STNK (bukan dari faktur)
            $totals['total_pajak'] += $item->pajak ?? 0;
            $totals['total_adm'] += $proses->adm1 ?? 0;
            $totals['total_jasa'] += $proses->jasa ?? 0;
            $totals['total_stck'] += $proses->stck ?? 0;
            $totals['total_total'] += $item->total ?? 0;
            $totals['total_progresif'] += $item->progresif_nominal ?? 0;
        }

        // Hitung statistik status (ambil semua data untuk statistik)
        $allData = Stnk::with(['faktur'])
            ->whereHas('faktur', function ($q) use ($request) {
                $q->where('dealer_id', $request->dealer_id);
            })
            ->get();

        $stats = [
            'total' => $allData->count(),
            'belum' => $allData->whereNull('printed_at')->whereNull('exported_at')->count(),
            'printed' => $allData->whereNotNull('printed_at')->whereNull('exported_at')->count(),
            'exported' => $allData->whereNotNull('exported_at')->count(),
        ];

        return view('admin.export.tagihan', compact(
            'data',
            'dealers',
            'selectedDealer',
            'stats',
            'totals'
        ));
    }

    /**
     * =========================
     * EXPORT EXCEL TAGIHAN
     * =========================
     */
    public function exportTagihanExcel(Request $request)
    {
        $request->validate([
            'dealer_id' => 'required',
            'tagihan_columns' => 'required|array|min:1',
            'title' => 'required|string|max:255',
            'selected_ids' => 'required|string',
            'nama_penerima' => 'required|string|max:100',
            'telp_penerima' => 'nullable|string|max:20'
        ]);

        $selectedIds = json_decode($request->selected_ids, true);

        if (empty($selectedIds)) {
            return back()->with('error', 'Pilih minimal 1 data!');
        }

        $data = Stnk::with([
                'faktur.type',
                'faktur.dealer',
                'faktur.wilayah',
                'faktur.proses'
            ])
            ->whereIn('id', $selectedIds)
            ->whereHas('faktur', function ($q) use ($request) {
                $q->where('dealer_id', $request->dealer_id);
            })
            ->get();

        // Ambil nama dealer dari data pertama
        $dealer = optional($data->first()->faktur->dealer)->nama_dealer ?? '-';

        // Update exported_at untuk SEMUA yang dipilih
        Stnk::whereIn('id', $selectedIds)
            ->update([
                'exported_at' => now(),
                'printed_at' => null  // Reset print status saat export
            ]);

        return Excel::download(
            new TagihanExport(
                $data,
                $request->tagihan_columns,
                $request->title,
                $dealer,
                $request->nama_penerima,
                $request->telp_penerima
            ),
            'tagihan-' . date('Y-m-d-His') . '.xlsx'
        );
    }

    /**
     * =========================
     * PRINT TAGIHAN
     * =========================
     */
    public function printTagihan(Request $request)
    {
        $request->validate([
            'dealer_id' => 'required',
            'tagihan_columns' => 'required|array|min:1',
            'title' => 'required|string|max:255',
            'selected_ids' => 'required|string',
            'nama_penerima' => 'required|string|max:100',
            'telp_penerima' => 'nullable|string|max:20'
        ]);

        $selectedIds = json_decode($request->selected_ids, true);

        if (empty($selectedIds)) {
            return back()->with('error', 'Pilih minimal 1 data!');
        }

        $data = Stnk::with([
                'faktur.type',
                'faktur.dealer',
                'faktur.wilayah',
                'faktur.proses'
            ])
            ->whereIn('id', $selectedIds)
            ->whereHas('faktur', function ($q) use ($request) {
                $q->where('dealer_id', $request->dealer_id);
            })
            ->get();

        // Update printed_at untuk SEMUA yang dipilih
        Stnk::whereIn('id', $selectedIds)
            ->update(['printed_at' => now()]);

        return view('admin.export.print-tagihan', compact('data', 'request'));
    }

    /**
     * =========================
     * RESET STATUS TAGIHAN
     * =========================
     */
    public function resetStatus(Request $request)
    {
        $request->validate([
            'stnk_ids' => 'required|array',
            'action' => 'required|in:reset_print,reset_export,reset_all'
        ]);

        $query = Stnk::whereIn('id', $request->stnk_ids);

        switch ($request->action) {
            case 'reset_print':
                $query->update(['printed_at' => null]);
                $message = 'Status print berhasil direset';
                break;

            case 'reset_export':
                $query->update(['exported_at' => null]);
                $message = 'Status export berhasil direset';
                break;

            case 'reset_all':
                $query->update([
                    'printed_at' => null,
                    'exported_at' => null
                ]);
                $message = 'Status berhasil direset semua';
                break;
        }

        return back()->with('success', $message);
    }
}
