<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BpkbExport;
use App\Http\Controllers\Controller;
use App\Models\Bpkb;
use App\Models\Dealer;
use App\Models\Faktur;
use App\Models\Stnk;
use App\Models\Type;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BpkbController extends Controller
{
    /**
     * =========================
     * HALAMAN BPKB - DENGAN PAGINATION
     * =========================
     */
    public function bpkbIndex(Request $request)
    {
        // Ambil data dealer dengan statistik
        $dealers = Dealer::withCount(['fakturs'])
            ->orderBy('nama_dealer')
            ->get();

        // Hitung statistik BPKB per dealer
        foreach ($dealers as $dealer) {
            $dealer->bpkb_ready_count = $dealer->fakturs()
                ->whereHas('bpkb', function($query) {
                    $query->whereNotNull('no_bpkb');
                })
                ->count();

            $dealer->stnk_ready_count = $dealer->fakturs()
                ->whereHas('stnk', function($query) {
                    $query->whereNotNull('no_polisi');
                })
                ->count();
        }

        // Jika belum pilih dealer, tampilkan tombol pilih dealer
        if (!$request->has('dealer_id') || !$request->filled('dealer_id')) {
            return view('admin.bpkb.index', compact('dealers'));
        }

        // Jika sudah pilih dealer
        $dealerId = $request->dealer_id;
        $selectedDealer = Dealer::findOrFail($dealerId);

        $query = Faktur::with([
            'dealer',
            'type',
            'wilayah',
            'stnk',
            'bpkb'
        ])
        ->where('dealer_id', $dealerId)
        ->whereHas('bpkb', function ($q) {
            $q->whereNotNull('no_bpkb');
        });

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                ->orWhereHas('bpkb', function($q) use ($search) {
                    $q->where('no_bpkb', 'like', "%{$search}%");
                })
                ->orWhereHas('stnk', function($q) use ($search) {
                    $q->where('no_polisi', 'like', "%{$search}%");
                })
                ->orWhereHas('wilayah', function($q) use ($search) {
                    $q->where('kode_bpkb', 'like', "%{$search}%");
                });
            });
        }

        // Filter status (print/export)
        if ($request->has('status') && $request->status != 'all') {
            if ($request->status == 'belum') {
                $query->where(function($q) {
                    $q->whereDoesntHave('bpkb', function($q) {
                        $q->whereNotNull('printed_at');
                    })
                    ->whereDoesntHave('bpkb', function($q) {
                        $q->whereNotNull('exported_at');
                    });
                });
            } elseif ($request->status == 'printed') {
                $query->whereHas('bpkb', function($q) {
                    $q->whereNotNull('printed_at')
                    ->whereNull('exported_at');
                });
            } elseif ($request->status == 'exported') {
                $query->whereHas('bpkb', function($q) {
                    $q->whereNotNull('exported_at');
                });
            }
        } else {
            // Default: hanya tampilkan yang belum diproses
            $query->where(function($q) {
                $q->whereDoesntHave('bpkb', function($q) {
                    $q->whereNotNull('printed_at');
                })
                ->whereDoesntHave('bpkb', function($q) {
                    $q->whereNotNull('exported_at');
                });
            });
        }

        // Filter tanggal
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // ✅ PAGINATION - 20 ITEMS PER PAGE
        $fakturs = $query->orderBy('nama_pemilik')->paginate(20)->withQueryString();

        return view('admin.bpkb.index', compact('fakturs', 'dealers', 'selectedDealer'));
    }
    /**
     * Export BPKB ke Excel - FIXED VERSION
     */
    public function exportBpkbExcel(Request $request)
    {
        try {
            // Validasi request
            $request->validate([
                'dealer_id' => 'required|integer|exists:dealers,id',
                'selected_ids' => 'nullable|string', // JSON string
                'search' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date',
                'bpkb_columns' => 'nullable|array',
                'title' => 'nullable|string'
            ]);

            // Decode selected_ids jika ada
            $selectedIds = $request->selected_ids ? json_decode($request->selected_ids, true) : [];

            // Query data dengan filter dealer
            $query = Faktur::with([
                'dealer',
                'type',
                'wilayah',
                'stnk',
                'bpkb'
            ])->where('dealer_id', $request->dealer_id)
            ->whereHas('bpkb', function ($q) {
                $q->whereNotNull('no_bpkb');
            });

            // ============== SAMA PERSIS KAYA PRINT ==============
            // Filter berdasarkan selected_ids
            if (!empty($selectedIds)) {
                // AMBIL FAKTUR ID DARI BPKB ID YANG DIPILIH
                $fakturIds = Bpkb::whereIn('id', $selectedIds)->pluck('faktur_id')->toArray();

                // KALO BPKB ID YANG DIPILIH GAK ADA, FALLBACK KE SELECTED ID LANGSUNG
                if (empty($fakturIds)) {
                    $query->whereIn('id', $selectedIds);
                } else {
                    $query->whereIn('id', $fakturIds);
                }
            }
            // ====================================================

            // Filter lainnya
            if ($request->has('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nama_pemilik', 'like', "%{$search}%")
                    ->orWhereHas('bpkb', function($q) use ($search) {
                        $q->where('no_bpkb', 'like', "%{$search}%");
                    })
                    ->orWhereHas('stnk', function($q) use ($search) {
                        $q->where('no_polisi', 'like', "%{$search}%");
                    });
                });
            }

            if ($request->has('start_date') && $request->start_date != '') {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // AMBIL DATA
            $fakturs = $query->orderBy('nama_pemilik')->get();
            $dealer = Dealer::find($request->dealer_id);

            // Update status export untuk BPKB yang dipilih
            if (!empty($selectedIds)) {
                $bpkbIds = Bpkb::whereIn('faktur_id', $fakturs->pluck('id'))->pluck('id');
                Bpkb::whereIn('id', $bpkbIds)->update(['exported_at' => now()]);
            }

            // Kolom yang dipilih
            $selectedColumns = $request->has('bpkb_columns') && !empty($request->bpkb_columns)
                ? $request->bpkb_columns
                : ['no', 'nama', 'kode_bpkb', 'no_bpkb', 'no_polisi'];

            $title = $request->title ?? 'Data_BPKB_' . ($dealer->nama_singkat ?? $dealer->id) . '_' . date('Ymd');

            // RETURN EXCEL
            return Excel::download(
                new BpkbExport($fakturs, $selectedColumns, $dealer, $title),
                $title . '.xlsx'
            );

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Gagal export: ' . $e->getMessage());
        }
    }

    /**
     * Print BPKB - FIXED VERSION
     */
    public function printBpkb(Request $request)
    {
        try {
            // Validasi request
            $request->validate([
                'dealer_id' => 'required|integer|exists:dealers,id',
                'selected_ids' => 'nullable|string', // JSON string
                'search' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date',
                'bpkb_columns' => 'nullable|array',
                'title' => 'nullable|string'
            ]);

            // Decode selected_ids jika ada
            $selectedIds = $request->selected_ids ? json_decode($request->selected_ids, true) : [];

            // Query data dengan filter dealer
            $query = Faktur::with([
                'dealer',
                'type',
                'wilayah',
                'stnk',
                'bpkb'
            ])->where('dealer_id', $request->dealer_id)
            ->whereHas('bpkb', function ($q) {
                $q->whereNotNull('no_bpkb');
            });

            // ============== FIX YANG INI BRO ==============
            // Filter berdasarkan selected_ids - INI YANG BIKIN DATA GA KEAMBIL
            if (!empty($selectedIds)) {
                // AMBIL FAKTUR ID DARI BPKB ID YANG DIPILIH
                $fakturIds = Bpkb::whereIn('id', $selectedIds)->pluck('faktur_id')->toArray();

                // KALO BPKB ID YANG DIPILIH GAK ADA, FALLBACK KE SELECTED ID LANGSUNG
                if (empty($fakturIds)) {
                    $query->whereIn('id', $selectedIds);
                } else {
                    $query->whereIn('id', $fakturIds);
                }
            }
            // ===============================================

            // Filter lainnya
            if ($request->has('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nama_pemilik', 'like', "%{$search}%")
                    ->orWhereHas('bpkb', function($q) use ($search) {
                        $q->where('no_bpkb', 'like', "%{$search}%");
                    })
                    ->orWhereHas('stnk', function($q) use ($search) {
                        $q->where('no_polisi', 'like', "%{$search}%");
                    });
                });
            }

            if ($request->has('start_date') && $request->start_date != '') {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            // AMBIL DATA - PASTIKAN SEMUA DATA YG DIPILIH KEAMBIL
            $fakturs = $query->orderBy('nama_pemilik')->get();
            $dealer = Dealer::find($request->dealer_id);

            // Update status print untuk BPKB yang dipilih
            if (!empty($selectedIds)) {
                $bpkbIds = Bpkb::whereIn('faktur_id', $fakturs->pluck('id'))->pluck('id');
                Bpkb::whereIn('id', $bpkbIds)->update(['printed_at' => now()]);
            }

            // Kolom yang dipilih
            $selectedColumns = $request->has('bpkb_columns') && !empty($request->bpkb_columns)
                ? $request->bpkb_columns
                : ['no', 'nama', 'kode_bpkb', 'no_bpkb', 'no_polisi'];

            $title = $request->title ?? 'Data BPKB ' . ($dealer->nama_dealer ?? '');

            // KALO AJAX, RETURN HTML LANGSUNG
            if ($request->ajax()) {
                return view('admin.bpkb.print', compact('fakturs', 'dealer', 'selectedColumns', 'title'))->render();
            }

            return view('admin.bpkb.print', compact('fakturs', 'dealer', 'selectedColumns', 'title'));

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Gagal print: ' . $e->getMessage());
        }
    }

    /**
     * Reset status BPKB
     */
    public function resetBpkbStatus(Request $request)
    {
        try {
            $request->validate([
                'bpkb_ids' => 'required|string', // JSON string
                'action' => 'required|in:reset_print,reset_export,reset_all'
            ]);

            $bpkbIds = json_decode($request->bpkb_ids, true);
            $action = $request->action;

            // Update berdasarkan action
            switch ($action) {
                case 'reset_print':
                    Bpkb::whereIn('id', $bpkbIds)
                        ->update(['printed_at' => null]);
                    break;

                case 'reset_export':
                    Bpkb::whereIn('id', $bpkbIds)
                        ->update(['exported_at' => null]);
                    break;

                case 'reset_all':
                    Bpkb::whereIn('id', $bpkbIds)
                        ->update([
                            'printed_at' => null,
                            'exported_at' => null
                        ]);
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil direset!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mereset status: ' . $e->getMessage()
            ], 500);
        }
    }
}
