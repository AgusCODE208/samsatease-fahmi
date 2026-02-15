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

class FakturController extends Controller
{
    /* =====================================================
    *  HALAMAN MANAGEMENT
    * ===================================================== */
    public function management(Request $request)
    {
        $query = Faktur::with([
            'dealer',
            'type.merk',
            'wilayah',
            'wilayahBeranak',
            'proses',
            'stnk.bpkb'
        ]);

        // 📅 FILTER DEFAULT: TAMPILKAN DATA HARI INI SAJA
        if (!$request->filled('tanggal_dari') && !$request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', Carbon::today());
        }

        // 🔍 SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%$search%")
                  ->orWhere('no_mesin', 'like', "%$search%")
                  ->orWhereHas('stnk', function ($stnk) use ($search) {
                      $stnk->where('no_polisi', 'like', "%$search%");
                  })
                  ->orWhereHas('stnk.bpkb', function ($bpkb) use ($search) {
                      $bpkb->where('no_bpkb', 'like', "%$search%");
                  });
            });
        }

        // 🎯 FILTER STATUS
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'belum_proses':
                    $query->whereDoesntHave('proses');
                    break;
                case 'proses':
                    $query->whereHas('proses')
                        ->whereDoesntHave('stnk');
                    break;
                case 'stnk':
                    $query->whereHas('stnk')
                        ->whereDoesntHave('stnk.bpkb');
                    break;
                case 'selesai':
                    $query->whereHas('stnk.bpkb');
                    break;
            }
        }

        // 🏪 FILTER DEALER
        if ($request->filled('dealer_id')) {
            $query->where('dealer_id', $request->dealer_id);
        }

        // 🏍 FILTER TYPE
        if ($request->filled('type_id')) {
            $query->where('type_id', $request->type_id);
        }

        // 🌍 FILTER WILAYAH
        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }

        // 🌍🌱 FILTER WILAYAH BERANAK (HANYA JIKA ADA)
        if ($request->filled('wilayah_beranak_id')) {
            $query->where('wilayah_beranak_id', $request->wilayah_beranak_id);
        }

        // 📅 FILTER TANGGAL
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        // 📄 PAGINATION - PERBAIKI POSISI
        $fakturs = $query->orderBy('created_at', 'desc')->paginate(50)->withQueryString();

        // DATA FILTER
        $dealers = Dealer::orderBy('nama_dealer')->get();
        $types = Type::orderBy('nama_type')->get();
        $wilayahs = Wilayah::orderBy('nama_wilayah')->get();

        // ============ PERBAIKAN: WILAYAH BERANAK UNTUK FILTER ============
        $wilayahBeranaksForFilter = collect();
        if ($request->filled('wilayah_id')) {
            $wilayahBeranaksForFilter = WilayahBeranak::where('wilayah_id', $request->wilayah_id)
                ->orderBy('nama_wilayah_beranak')
                ->get();
        }

        return view('admin.management', compact(
            'fakturs',
            'dealers',
            'types',
            'wilayahs',
            'wilayahBeranaksForFilter'
        ));
    }

    /* =====================================================
    *  GET WILAYAH BERANAK UNTUK FILTER - TAMBAHKAN METHOD INI
    * ===================================================== */
    public function getWilayahBeranakForFilter(Request $request)
    {
        $wilayahId = $request->wilayah_id;

        if (!$wilayahId) {
            return response()->json([
                'wilayahBeranaks' => []
            ]);
        }

        $wilayahBeranaks = WilayahBeranak::where('wilayah_id', $wilayahId)
            ->orderBy('nama_wilayah_beranak')
            ->get(['id', 'nama_wilayah_beranak as nama']);

        return response()->json([
            'wilayahBeranaks' => $wilayahBeranaks
        ]);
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

        // Ambil wilayah beranak berdasarkan wilayah yang dipilih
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
    public function destroyFaktur(Faktur $faktur)
    {
        if ($faktur->stnk && $faktur->stnk->bpkb) {
            return back()->with('error', 'Faktur sudah punya STNK & BPKB, tidak bisa dihapus');
        }

        // Hapus STNK jika ada
        if ($faktur->stnk) {
            $faktur->stnk->delete();
        }

        // Hapus PROSES jika ada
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

        // 🔹 BIAYA DEALER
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
    *  STNK (DENGAN PAJAK PROGRESIF)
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

        // Hitung pajak awal
        $pajakAwal = $faktur->type->pajak_normal ?? $faktur->pajak;

        // Konversi input pajak (format dengan titik) ke numeric
        $pajakInput = (int) str_replace('.', '', $request->pajak);

        // Validasi: jika progresif ke-1, pajak harus sama dengan pajak awal
        if ($request->progresif_ke == 1 && $pajakInput != $pajakAwal) {
            return back()->with('error', 'Untuk progresif ke-1, pajak harus sama dengan pajak awal');
        }

        // Hitung progresif nominal
        $progresifNominal = ($request->progresif_ke > 1) ? ($pajakInput - $pajakAwal) : 0;

        // Hitung total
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

        // Hitung pajak awal
        $pajakAwal = $faktur->type->pajak_normal ?? $faktur->pajak;

        // Konversi input pajak (format dengan titik) ke numeric
        $pajakInput = (int) str_replace('.', '', $request->pajak);

        // Validasi: jika progresif ke-1, pajak harus sama dengan pajak awal
        if ($request->progresif_ke == 1 && $pajakInput != $pajakAwal) {
            return back()->with('error', 'Untuk progresif ke-1, pajak harus sama dengan pajak awal');
        }

        // Hitung progresif nominal
        $progresifNominal = ($request->progresif_ke > 1) ? ($pajakInput - $pajakAwal) : 0;

        // Hitung total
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
    *  SUMMARY DATA (UNTUK CARD)
    * ===================================================== */
    public function getSummaryData(Request $request)
    {
        $query = Faktur::with(['proses', 'stnk']);

        // 📅 FILTER DEFAULT: TAMPILKAN DATA HARI INI SAJA
        // Kecuali jika user memilih filter tanggal manual
        if (!$request->filled('tanggal_dari') && !$request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', Carbon::today());
        }

        // Apply filters sama seperti di management()
        if ($request->filled('dealer_id')) {
            $query->where('dealer_id', $request->dealer_id);
        }
        if ($request->filled('type_id')) {
            $query->where('type_id', $request->type_id);
        }
        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'belum_proses':
                    $query->whereDoesntHave('proses');
                    break;
                case 'proses':
                    $query->whereHas('proses')
                        ->whereDoesntHave('stnk');
                    break;
                case 'stnk':
                    $query->whereHas('stnk')
                        ->whereDoesntHave('stnk.bpkb');
                    break;
                case 'selesai':
                    $query->whereHas('stnk.bpkb');
                    break;
            }
        }

        // 📅 FILTER TANGGAL (jika user memilih manual)
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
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
    *  DELETE MULTIPLE (UPDATE DENGAN VALIDASI)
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
                    // Hapus BPKB
                    if ($faktur->stnk && $faktur->stnk->bpkb) {
                        $faktur->stnk->bpkb->delete();
                    }

                    // Hapus STNK
                    if ($faktur->stnk) {
                        $faktur->stnk->delete();
                    }

                    // Hapus PROSES
                    if ($faktur->proses) {
                        $faktur->proses->delete();
                    }

                    // Hapus FAKTUR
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
