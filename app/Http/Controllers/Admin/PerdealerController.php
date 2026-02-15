<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bpkb;
use App\Models\Dealer;
use App\Models\Faktur;
use App\Models\Proses;
use App\Models\Stnk;
use App\Models\Type;
use App\Models\Wilayah;
use App\Models\WilayahBeranak;
use App\Models\WilayahBiayaDealer;
use App\Models\WilayahBiayaKategori;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerdealerController extends Controller
{
    public function perdealer(Request $request)
    {
        // Ambil semua dealer dengan count
        $dealers = Dealer::withCount([
            'fakturs',
            'fakturs as belum_proses_count' => function($query) {
                $query->whereDoesntHave('proses');
            },
            'fakturs as proses_count' => function($query) {
                $query->whereHas('proses')->whereDoesntHave('stnk');
            },
            'fakturs as stnk_count' => function($query) {
                $query->whereHas('stnk')->whereDoesntHave('stnk.bpkb');
            },
            'fakturs as selesai_count' => function($query) {
                $query->whereHas('stnk.bpkb');
            }
        ])->orderBy('nama_dealer')->get();

        // ============ DEFINISIKAN SEMUA VARIABLE DI AWAL ============
        $selectedDealer = null;
        $fakturs = collect();
        $typesForDealer = collect();
        $wilayahsForDealer = collect();
        $wilayahBeranaksForFilter = collect(); // PENTING: untuk filter

        // ============ JIKA ADA DEALER_ID DI REQUEST ============
        if ($request->filled('dealer_id')) {
            $selectedDealer = Dealer::find($request->dealer_id);

            if ($selectedDealer) {
                // ============ AMBIL DATA UNTUK DROPDOWN ============
                // Types untuk dealer yang dipilih
                $typesForDealer = Type::where('merk_id', $selectedDealer->merk_id)
                    ->where(function($query) use ($selectedDealer) {
                        $query->where('dealer_id', $selectedDealer->id)
                            ->orWhereNull('dealer_id');
                    })
                    ->orderBy('nama_type')
                    ->get();

                // Wilayah untuk dealer yang dipilih dengan biaya
                $wilayahBiaya = WilayahBiayaDealer::with('wilayah')
                    ->where('dealer_id', $selectedDealer->id)
                    ->get();

                $wilayahsForDealer = $wilayahBiaya->map(function($wb) {
                    if ($wb->wilayah) {
                        return (object)[
                            'id' => $wb->wilayah_id,
                            'nama_wilayah' => $wb->wilayah->nama_wilayah,
                            'adm' => $wb->adm ?? 0,
                            'jasa' => $wb->jasa ?? 0,
                            'stck' => $wb->stck ?? 0
                        ];
                    }
                    return null;
                })->filter();

                // ============ AMBIL WILAYAH BERANAK UNTUK FILTER ============
                if ($request->filled('wilayah_id')) {
                    $wilayahBeranaksForFilter = WilayahBeranak::where('wilayah_id', $request->wilayah_id)
                        ->orderBy('nama_wilayah_beranak')
                        ->get();
                }

                // ============ QUERY FAKTUR BERDASARKAN DEALER ============
                $query = Faktur::with([
                    'dealer',
                    'type',
                    'wilayah',
                    'wilayahBeranak',
                    'proses',
                    'stnk',
                    'stnk.bpkb'
                ])->where('dealer_id', $request->dealer_id);

                // 📅 FILTER DEFAULT: TAMPILKAN DATA HARI INI SAJA
                if (!$request->filled('start_date') && !$request->filled('end_date')) {
                    $query->whereDate('created_at', Carbon::today());
                }

                // 🔍 SEARCH
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function($q) use ($search) {
                        $q->where('nama_pemilik', 'like', "%{$search}%")
                          ->orWhere('no_mesin', 'like', "%{$search}%")
                          ->orWhereHas('stnk', function($q) use ($search) {
                              $q->where('no_polisi', 'like', "%{$search}%");
                          })
                          ->orWhereHas('stnk.bpkb', function($q) use ($search) {
                              $q->where('no_bpkb', 'like', "%{$search}%");
                          });
                    });
                }

                // 🎯 FILTER TYPE
                if ($request->filled('type_id')) {
                    $query->where('type_id', $request->type_id);
                }

                // 🎯 FILTER WILAYAH
                if ($request->filled('wilayah_id')) {
                    $query->where('wilayah_id', $request->wilayah_id);
                }

                // 🎯 FILTER WILAYAH BERANAK
                if ($request->filled('wilayah_beranak_id')) {
                    $query->where('wilayah_beranak_id', $request->wilayah_beranak_id);
                }

                // 🎯 FILTER STATUS
                if ($request->filled('status')) {
                    switch ($request->status) {
                        case 'belum_proses':
                            $query->whereDoesntHave('proses');
                            break;
                        case 'proses':
                            $query->whereHas('proses')->whereDoesntHave('stnk');
                            break;
                        case 'stnk':
                            $query->whereHas('stnk')->whereDoesntHave('stnk.bpkb');
                            break;
                        case 'selesai':
                            $query->whereHas('stnk.bpkb');
                            break;
                    }
                }

                // 📅 FILTER TANGGAL
                if ($request->filled('start_date')) {
                    $query->whereDate('created_at', '>=', $request->start_date);
                }
                if ($request->filled('end_date')) {
                    $query->whereDate('created_at', '<=', $request->end_date);
                }

                // 📄 PAGINATION - 50 DATA PER PAGE (SAMA DENGAN MANAGEMENT)
                $fakturs = $query->latest()->paginate(50)->withQueryString();
            }
        }

        return view('admin.Perdealer', compact(
            'dealers',
            'selectedDealer',
            'fakturs',
            'typesForDealer',
            'wilayahsForDealer',
            'wilayahBeranaksForFilter' // PASTIKAN VARIABLE INI ADA
        ));
    }

    /* =====================================================
    *  GET WILAYAH BERANAK UNTUK FILTER
    * ===================================================== */
    public function getWilayahBeranakForFilter(Request $request)
    {
        $wilayahId = $request->wilayah_id;

        if (!$wilayahId) {
            return response()->json(['wilayahBeranaks' => []]);
        }

        $wilayahBeranaks = WilayahBeranak::where('wilayah_id', $wilayahId)
            ->orderBy('nama_wilayah_beranak')
            ->get(['id', 'nama_wilayah_beranak as nama']);

        return response()->json(['wilayahBeranaks' => $wilayahBeranaks]);
    }

    /* =====================================================
    *  AMBIL DATA UNTUK DROPDOWN (AJAX)
    * ===================================================== */
    public function getFormData(Request $request)
    {
        $dealerId = $request->dealer_id;
        $dealer = Dealer::with('merk')->find($dealerId);

        if (!$dealer || !$dealer->merk) {
            return response()->json([
                'success' => false,
                'types' => [],
                'wilayahs' => [],
                'wilayahBeranaks' => []
            ]);
        }

        $merkId = $dealer->merk_id;

        // Ambil types
        $types = Type::where('merk_id', $merkId)
            ->where(function($query) use ($dealerId) {
                $query->where('dealer_id', $dealerId)
                      ->orWhereNull('dealer_id');
            })
            ->orderBy('nama_type')
            ->get();

        // Ambil wilayah dengan biaya
        $wilayahBiaya = WilayahBiayaDealer::with('wilayah')
            ->where('dealer_id', $dealerId)
            ->get();

        $wilayahs = [];
        foreach ($wilayahBiaya as $wb) {
            if ($wb->wilayah) {
                $wilayahs[] = [
                    'id' => $wb->wilayah_id,
                    'nama' => $wb->wilayah->nama_wilayah,
                    'adm' => $wb->adm ?? 0,
                    'jasa' => $wb->jasa ?? 0,
                    'stck' => $wb->stck ?? 0
                ];
            }
        }

        // Ambil wilayah beranak
        $wilayahBeranaks = [];
        if ($request->filled('wilayah_id')) {
            $wilayahBeranaks = WilayahBeranak::where('wilayah_id', $request->wilayah_id)
                ->orderBy('nama_wilayah_beranak')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'nama' => $item->nama_wilayah_beranak
                    ];
                });
        }

        return response()->json([
            'success' => true,
            'types' => $types,
            'wilayahs' => $wilayahs,
            'wilayahBeranaks' => $wilayahBeranaks,
            'merk_id' => $merkId
        ]);
    }

    /* =====================================================
    *  SUMMARY DATA (UNTUK CARD)
    * ===================================================== */
    public function getSummaryData(Request $request)
    {
        $query = Faktur::with(['proses', 'stnk']);

        // Filter dealer_id wajib
        if (!$request->filled('dealer_id')) {
            return response()->json([
                'total_pajak' => 0,
                'total_adm' => 0,
                'total_jasa' => 0,
                'total_stck' => 0,
                'total_keseluruhan' => 0,
                'total_transaksi' => 0
            ]);
        }

        $query->where('dealer_id', $request->dealer_id);

        // 📅 FILTER DEFAULT: TAMPILKAN DATA HARI INI SAJA
        if (!$request->filled('start_date') && !$request->filled('end_date')) {
            $query->whereDate('created_at', Carbon::today());
        }

        // Apply filters
        if ($request->filled('type_id')) {
            $query->where('type_id', $request->type_id);
        }
        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }
        if ($request->filled('wilayah_beranak_id')) {
            $query->where('wilayah_beranak_id', $request->wilayah_beranak_id);
        }
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'belum_proses':
                    $query->whereDoesntHave('proses');
                    break;
                case 'proses':
                    $query->whereHas('proses')->whereDoesntHave('stnk');
                    break;
                case 'stnk':
                    $query->whereHas('stnk')->whereDoesntHave('stnk.bpkb');
                    break;
                case 'selesai':
                    $query->whereHas('stnk.bpkb');
                    break;
            }
        }

        // 📅 FILTER TANGGAL
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $fakturs = $query->get();

        $summary = [
            'total_pajak' => 0,
            'total_adm' => 0,
            'total_jasa' => 0,
            'total_stck' => 0,
            'total_keseluruhan' => 0,
            'total_transaksi' => $fakturs->count()
        ];

        foreach ($fakturs as $faktur) {
            // Pajak
            if ($faktur->stnk) {
                $summary['total_pajak'] += $faktur->stnk->pajak;
            } else {
                $summary['total_pajak'] += $faktur->pajak;
            }

            // ADM, Jasa, STCK dari proses
            if ($faktur->proses) {
                $summary['total_adm'] += $faktur->proses->adm1;
                $summary['total_jasa'] += $faktur->proses->jasa;
                $summary['total_stck'] += $faktur->proses->stck;
            }
        }

        // Total keseluruhan
        $summary['total_keseluruhan'] =
            $summary['total_pajak'] +
            $summary['total_adm'] +
            $summary['total_jasa'] +
            $summary['total_stck'];

        return response()->json($summary);
    }

    /* =====================================================
    *  STORE FAKTUR - ADM2 OTOMATIS TERISI
    * ===================================================== */
    public function storeFaktur(Request $request)
    {
        $request->validate([
            'dealer_id'    => 'required|exists:dealers,id',
            'type_id'      => 'required|exists:types,id',
            'wilayah_id'   => 'required|exists:wilayahs,id',
            'wilayah_beranak_id' => 'nullable|exists:wilayah_beranaks,id',
            'nama_pemilik' => 'required|string',
            'no_mesin'     => 'required|unique:fakturs,no_mesin',
        ]);

        $type = Type::findOrFail($request->type_id);
        
        // 🔥 HITUNG ADM2 DARI WILAYAH BIAYA KATEGORI
        $adm2 = 0;
        $query = WilayahBiayaKategori::where('wilayah_id', $request->wilayah_id);
        
        if ($request->filled('wilayah_beranak_id')) {
            $query->where('wilayah_beranak_id', $request->wilayah_beranak_id);
        } else {
            $query->whereNull('wilayah_beranak_id');
        }
        
        $biayaKategori = $query->first();
        if ($biayaKategori) {
            $adm2 = $biayaKategori->adm ?? 0;
        }

        Faktur::create([
            'dealer_id'    => $request->dealer_id,
            'type_id'      => $request->type_id,
            'wilayah_id'   => $request->wilayah_id,
            'wilayah_beranak_id' => $request->wilayah_beranak_id,
            'nama_pemilik' => $request->nama_pemilik,
            'no_mesin'     => $request->no_mesin,
            'pajak'        => $type->pajak_normal,
            'adm2'         => $adm2, // 🔥 ADM2 LANGSUNG TERISI!
        ]);

        return back()->with('success', 'Faktur berhasil dibuat. ADM2: Rp ' . number_format($adm2, 0, ',', '.'));
    }

    /* =====================================================
    *  UPDATE FAKTUR - ADM2 UPDATE OTOMATIS
    * ===================================================== */
    public function updateFaktur(Request $request, Faktur $faktur)
    {
        $request->validate([
            'type_id'      => 'required|exists:types,id',
            'wilayah_id'   => 'required|exists:wilayahs,id',
            'wilayah_beranak_id' => 'nullable|exists:wilayah_beranaks,id',
            'nama_pemilik' => 'required|string',
            'no_mesin'     => 'required|unique:fakturs,no_mesin,' . $faktur->id,
        ]);

        $type = Type::findOrFail($request->type_id);
        
        // 🔥 HITUNG ULANG ADM2 BERDASARKAN WILAYAH BARU
        $adm2 = 0;
        $query = WilayahBiayaKategori::where('wilayah_id', $request->wilayah_id);
        
        if ($request->filled('wilayah_beranak_id')) {
            $query->where('wilayah_beranak_id', $request->wilayah_beranak_id);
        } else {
            $query->whereNull('wilayah_beranak_id');
        }
        
        $biayaKategori = $query->first();
        if ($biayaKategori) {
            $adm2 = $biayaKategori->adm ?? 0;
        }

        $faktur->update([
            'type_id'      => $request->type_id,
            'wilayah_id'   => $request->wilayah_id,
            'wilayah_beranak_id' => $request->wilayah_beranak_id,
            'nama_pemilik' => $request->nama_pemilik,
            'no_mesin'     => $request->no_mesin,
            'pajak'        => $type->pajak_normal,
            'adm2'         => $adm2, // 🔥 ADM2 UPDATE OTOMATIS!
        ]);

        return back()->with('success', 'Faktur berhasil diupdate. ADM2: Rp ' . number_format($adm2, 0, ',', '.'));
    }

    /* =====================================================
    *  DELETE FAKTUR
    * ===================================================== */
    public function destroyFaktur(Faktur $faktur)
    {
        if ($faktur->stnk && $faktur->stnk->bpkb) {
            return back()->with('error', 'Faktur sudah punya STNK & BPKB, tidak bisa dihapus');
        }

        if ($faktur->stnk) {
            $faktur->stnk->delete();
        }

        if ($faktur->proses) {
            $faktur->proses->delete();
        }

        $faktur->delete();

        return back()->with('success', 'Faktur berhasil dihapus');
    }

    /* =====================================================
    *  PROSES - TANPA ADM2 (KARENA UDAH DI FAKTUR)
    * ===================================================== */
    public function storeProses(Faktur $faktur)
    {
        if ($faktur->proses) {
            return back()->with('error', 'Proses sudah ada');
        }

        $biayaDealer = WilayahBiayaDealer::where('dealer_id', $faktur->dealer_id)
            ->where('wilayah_id', $faktur->wilayah_id)
            ->first();

        // BUAT PROSES TANPA ADM2!
        Proses::create([
            'faktur_id' => $faktur->id,
            'adm1' => $biayaDealer->adm ?? 0,
            // 'adm2' DIHILANGKAN!
            'jasa' => $biayaDealer->jasa ?? 0,
            'stck' => $biayaDealer->stck ?? 0,
        ]);

        return back()->with('success', 'Proses berhasil dibuat');
    }

    /* =====================================================
    *  STNK
    * ===================================================== */
    public function storeStnk(Request $request, Faktur $faktur)
    {
        $request->validate([
            'no_polisi' => 'required|unique:stnks,no_polisi',
            'progresif_ke' => 'required|integer|min:1',
            'pajak' => 'required',
            'tahun' => 'nullable|integer|digits:4',
            'tahun_acc' => 'nullable|integer|digits:4',
        ]);

        if (!$faktur->proses) {
            return back()->with('error', 'Proses belum dibuat');
        }

        $proses = $faktur->proses;
        $pajakAwal = $faktur->type->pajak_normal ?? $faktur->pajak;
        $pajakInput = (int) str_replace('.', '', $request->pajak);

        if ($request->progresif_ke == 1 && $pajakInput != $pajakAwal) {
            return back()->with('error', 'Untuk progresif ke-1, pajak harus sama dengan pajak awal');
        }

        $progresifNominal = ($request->progresif_ke > 1) ? ($pajakInput - $pajakAwal) : 0;
        $total = $pajakInput + $proses->adm1 + $proses->jasa + $proses->stck;

        Stnk::create([
            'faktur_id' => $faktur->id,
            'proses_id' => $proses->id,
            'no_polisi' => $request->no_polisi,
            'pajak'     => $pajakInput,
            'tahun'     => $request->tahun,
            'tahun_acc' => $request->tahun_acc,
            'progresif_ke' => $request->progresif_ke,
            'progresif_nominal' => $progresifNominal,
            'total'     => $total,
        ]);

        return back()->with('success', 'STNK berhasil dibuat');
    }

    public function updateStnk(Request $request, Stnk $stnk)
    {
        $request->validate([
            'no_polisi' => 'required|unique:stnks,no_polisi,' . $stnk->id,
            'progresif_ke' => 'required|integer|min:1',
            'pajak' => 'required',
            'tahun' => 'nullable|integer|digits:4',
            'tahun_acc' => 'nullable|integer|digits:4',
        ]);

        $faktur = $stnk->faktur;
        $proses = $faktur->proses;
        $pajakAwal = $faktur->type->pajak_normal ?? $faktur->pajak;
        $pajakInput = (int) str_replace('.', '', $request->pajak);

        if ($request->progresif_ke == 1 && $pajakInput != $pajakAwal) {
            return back()->with('error', 'Untuk progresif ke-1, pajak harus sama dengan pajak awal');
        }

        $progresifNominal = ($request->progresif_ke > 1) ? ($pajakInput - $pajakAwal) : 0;
        $total = $pajakInput + $proses->adm1 + $proses->jasa + $proses->stck;

        $stnk->update([
            'no_polisi' => $request->no_polisi,
            'pajak'     => $pajakInput,
            'tahun'     => $request->tahun,
            'tahun_acc' => $request->tahun_acc,
            'progresif_ke' => $request->progresif_ke,
            'progresif_nominal' => $progresifNominal,
            'total'     => $total,
        ]);

        return back()->with('success', 'STNK berhasil diupdate');
    }

    public function destroyStnk(Stnk $stnk)
    {
        if ($stnk->bpkb) {
            return back()->with('error', 'STNK sudah punya BPKB');
        }

        $stnk->delete();
        return back()->with('success', 'STNK berhasil dihapus');
    }

    /* =====================================================
    *  BPKB
    * ===================================================== */
    public function storeBpkb(Request $request, Stnk $stnk)
    {
        $request->validate([
            'no_bpkb' => 'required|unique:bpkbs,no_bpkb',
        ]);

        Bpkb::create([
            'faktur_id' => $stnk->faktur_id,
            'stnk_id'   => $stnk->id,
            'no_bpkb'   => $request->no_bpkb,
        ]);

        return back()->with('success', 'BPKB berhasil dibuat');
    }

    public function updateBpkb(Request $request, Bpkb $bpkb)
    {
        $request->validate([
            'no_bpkb' => 'required|unique:bpkbs,no_bpkb,' . $bpkb->id,
        ]);

        $bpkb->update([
            'no_bpkb' => $request->no_bpkb,
        ]);

        return back()->with('success', 'BPKB berhasil diupdate');
    }

    public function destroyBpkb(Bpkb $bpkb)
    {
        $bpkb->delete();
        return back()->with('success', 'BPKB berhasil dihapus');
    }

    /* =====================================================
    *  DELETE MULTIPLE
    * ===================================================== */
    public function deleteMultipleFakturs(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:fakturs,id'
        ]);

        try {
            DB::transaction(function () use ($request) {
                $fakturs = Faktur::with(['proses', 'stnk.bpkb'])
                    ->whereIn('id', $request->ids)
                    ->get();

                foreach ($fakturs as $faktur) {
                    if ($faktur->stnk && $faktur->stnk->bpkb) {
                        $faktur->stnk->bpkb->delete();
                    }
                    if ($faktur->stnk) {
                        $faktur->stnk->delete();
                    }
                    if ($faktur->proses) {
                        $faktur->proses->delete();
                    }
                    $faktur->delete();
                }
            });

            return response()->json([
                'success' => true,
                'message' => count($request->ids) . ' Data berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus Data: ' . $e->getMessage()
            ], 500);
        }
    }
}
