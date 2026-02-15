<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Kategori;
use App\Models\Log;
use App\Models\User;
use App\Models\Wilayah;
use App\Models\WilayahBeranak;
use App\Models\WilayahBiayaDealer;
use App\Models\WilayahBiayaKategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class WilayahController extends Controller
{
    public function Wilayah(Request $request)
    {
        // Search & Filter logic
        $query = Kategori::query();

        // Filter berdasarkan kategori
        if ($request->filled('kategori_filter')) {
            $query->where('id', $request->kategori_filter);
        }

        // Filter berdasarkan wilayah
        $wilayahFilter = null;
        if ($request->filled('wilayah_filter')) {
            $wilayahFilter = $request->wilayah_filter;
            $query->whereHas('wilayahs', function($q) use ($wilayahFilter) {
                $q->where('id', $wilayahFilter);
            });
        }

        // Filter berdasarkan dealer
        if ($request->filled('dealer_filter')) {
            $dealerFilter = $request->dealer_filter;
            $query->whereHas('wilayahs.wilayahBiayaDealers', function($q) use ($dealerFilter) {
                $q->where('dealer_id', $dealerFilter);
            });
        }

        // Search umum
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_kategori', 'like', "%{$search}%")
                  ->orWhereHas('wilayahs', function($q2) use ($search) {
                      $q2->where('nama_wilayah', 'like', "%{$search}%")
                         ->orWhereHas('wilayahBeranaks', function($q3) use ($search) {
                             $q3->where('nama_wilayah_beranak', 'like', "%{$search}%");
                         })
                         ->orWhereHas('wilayahBiayaDealers.dealer', function($q4) use ($search) {
                             $q4->where('nama_dealer', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $kategoris = $query->with([
            'wilayahs' => function ($q) use ($wilayahFilter, $request) {
                if ($wilayahFilter) {
                    $q->where('id', $wilayahFilter);
                }

                // Filter dealer di tingkat wilayah
                if ($request->filled('dealer_filter')) {
                    $q->whereHas('wilayahBiayaDealers', function($q2) use ($request) {
                        $q2->where('dealer_id', $request->dealer_filter);
                    });
                }

                $q->orderBy('nama_wilayah')
                  ->withCount(['wilayahBeranaks', 'wilayahBiayaKategoris', 'wilayahBiayaDealers']);
            },
            'wilayahs.wilayahBeranaks',
            'wilayahs.wilayahBiayaKategoris.wilayahBeranak',
            'wilayahs.wilayahBiayaDealers' => function($q) use ($request) {
                if ($request->filled('dealer_filter')) {
                    $q->where('dealer_id', $request->dealer_filter);
                }
                $q->with('dealer');
            },
        ])
        ->orderBy('nama_kategori')
        ->paginate(25)
        ->withQueryString();

        $allKategoris = Kategori::orderBy('nama_kategori')->get();
        $allWilayahs = Wilayah::orderBy('nama_wilayah')->get();
        $dealers = Dealer::orderBy('nama_dealer')->get();

        return view('master.wilayah', compact('kategoris', 'allKategoris', 'allWilayahs', 'dealers'));
    }

    // Helper function untuk konversi currency
    private function convertCurrencyToFloat($value)
    {
        if (empty($value)) return 0;

        // Hapus semua titik (pemisah ribuan)
        $value = str_replace('.', '', $value);
        // Ganti koma dengan titik (pemisah desimal)
        $value = str_replace(',', '.', $value);

        return floatval($value);
    }

    // ==================== CRUD KATEGORI ====================
    public function TambahKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function EditKategori(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,' . $id,
        ]);

        Kategori::findOrFail($id)->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui');
    }

    public function HapusKategori($id)
    {
        $kategori = Kategori::withCount('wilayahs')->findOrFail($id);

        if ($kategori->wilayahs_count > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori karena masih memiliki wilayah terkait');
        }

        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus');
    }

    // ==================== CRUD WILAYAH ====================
    public function TambahWilayah(Request $request)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'nama_wilayah' => 'required|string|max:100|unique:wilayahs,nama_wilayah',
            'kode_bpkb'    => 'nullable|string|max:2|regex:/^[A-Z]+$/|unique:wilayahs,kode_bpkb',
        ]);

        Wilayah::create([
            'kategori_id'  => $request->kategori_id,
            'nama_wilayah' => $request->nama_wilayah,
            'kode_bpkb'    => $request->kode_bpkb ? strtoupper($request->kode_bpkb) : null,
        ]);

        return back()->with('success', 'Wilayah berhasil ditambahkan');
    }

    public function EditWilayah(Request $request, $id)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'nama_wilayah' => 'required|string|max:100|unique:wilayahs,nama_wilayah,' . $id,
            'kode_bpkb'    => 'nullable|string|max:2|regex:/^[A-Z]+$/|unique:wilayahs,kode_bpkb,' . $id,
        ]);

        Wilayah::findOrFail($id)->update([
            'kategori_id'  => $request->kategori_id,
            'nama_wilayah' => $request->nama_wilayah,
            'kode_bpkb'    => $request->kode_bpkb ? strtoupper($request->kode_bpkb) : null,
        ]);

        return back()->with('success', 'Wilayah berhasil diperbarui');
    }

    public function HapusWilayah($id)
    {
        $wilayah = Wilayah::withCount([
            'wilayahBeranaks',
            'wilayahBiayaDealers',
            'wilayahBiayaKategoris'
        ])->findOrFail($id);

        if (
            $wilayah->wilayah_beranaks_count > 0 ||
            $wilayah->wilayah_biaya_dealers_count > 0 ||
            $wilayah->wilayah_biaya_kategoris_count > 0
        ) {
            return back()->with('error', 'Tidak dapat menghapus wilayah karena masih memiliki data terkait');
        }

        $wilayah->delete();

        return back()->with('success', 'Wilayah berhasil dihapus');
    }

    // ==================== CRUD WILAYAH BERANAK ====================
    public function TambahWilayahBeranak(Request $request)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_wilayah_beranak' => [
                'required',
                'string',
                'max:100',
                Rule::unique('wilayah_beranaks')
                    ->where('wilayah_id', $request->wilayah_id),
            ],
        ]);

        WilayahBeranak::create([
            'wilayah_id' => $request->wilayah_id,
            'nama_wilayah_beranak' => $request->nama_wilayah_beranak
        ]);

        return back()->with('success', 'Wilayah beranak berhasil ditambahkan');
    }

    public function EditWilayahBeranak(Request $request, $id)
    {
        $beranak = WilayahBeranak::findOrFail($id);

        $request->validate([
            'nama_wilayah_beranak' => [
                'required',
                'string',
                'max:100',
                Rule::unique('wilayah_beranaks')
                    ->where('wilayah_id', $beranak->wilayah_id)
                    ->ignore($id),
            ],
        ]);

        $beranak->update([
            'nama_wilayah_beranak' => $request->nama_wilayah_beranak
        ]);

        return back()->with('success', 'Wilayah beranak berhasil diperbarui');
    }

    public function HapusWilayahBeranak($id)
    {
        $beranak = WilayahBeranak::withCount('wilayahBiayaKategoris')->findOrFail($id);

        if ($beranak->wilayah_biaya_kategoris_count > 0) {
            return back()->with('error', 'Tidak dapat menghapus wilayah beranak karena masih memiliki biaya kategori terkait');
        }

        $beranak->delete();
        return back()->with('success', 'Wilayah beranak berhasil dihapus');
    }

    // ==================== CRUD BIAYA KATEGORI (ADM Global) ====================
    public function TambahWilayahBiayaKategori(Request $request)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'wilayah_beranak_id' => 'nullable|exists:wilayah_beranaks,id',
            'adm' => 'required',
        ]);

        // Konversi string ke numeric
        $adm = $this->convertCurrencyToFloat($request->adm);

        // Validasi numeric setelah konversi
        if (!is_numeric($adm) || $adm < 0) {
            return back()->with('error', 'Format angka tidak valid')->withInput();
        }

        // Cek apakah sudah ada biaya untuk kombinasi yang sama
        $existing = WilayahBiayaKategori::where('wilayah_id', $request->wilayah_id)
            ->where('wilayah_beranak_id', $request->wilayah_beranak_id)
            ->first();

        if ($existing) {
            return back()->with('error', 'Biaya kategori sudah ada untuk kombinasi wilayah dan beranak ini');
        }

        WilayahBiayaKategori::create([
            'wilayah_id' => $request->wilayah_id,
            'wilayah_beranak_id' => $request->wilayah_beranak_id,
            'adm' => $adm,
        ]);

        return back()->with('success', 'Biaya kategori berhasil ditambahkan');
    }

    public function EditWilayahBiayaKategori(Request $request, $id)
    {
        $request->validate([
            'adm' => 'required',
        ]);

        $adm = $this->convertCurrencyToFloat($request->adm);

        if (!is_numeric($adm) || $adm < 0) {
            return back()->with('error', 'Format angka tidak valid')->withInput();
        }

        $biaya = WilayahBiayaKategori::findOrFail($id);
        $biaya->update(['adm' => $adm]);

        return back()->with('success', 'Biaya kategori berhasil diperbarui');
    }

    public function HapusWilayahBiayaKategori($id)
    {
        WilayahBiayaKategori::findOrFail($id)->delete();
        return back()->with('success', 'Biaya kategori berhasil dihapus');
    }

    // ==================== CRUD BIAYA DEALER ====================
    public function TambahWilayahBiayaDealer(Request $request)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'dealer_id' => 'required|exists:dealers,id',
            'adm' => 'required',
            'jasa' => 'required',
            'stck' => 'required',
        ]);

        // Konversi semua input harga
        $adm = $this->convertCurrencyToFloat($request->adm);
        $jasa = $this->convertCurrencyToFloat($request->jasa);
        $stck = $this->convertCurrencyToFloat($request->stck);

        // Validasi numeric
        if (!is_numeric($adm) || !is_numeric($jasa) || !is_numeric($stck) ||
            $adm < 0 || $jasa < 0 || $stck < 0) {
            return back()->with('error', 'Format angka tidak valid')->withInput();
        }

        // Cek apakah sudah ada biaya untuk dealer di wilayah ini
        $existing = WilayahBiayaDealer::where('wilayah_id', $request->wilayah_id)
            ->where('dealer_id', $request->dealer_id)
            ->first();

        if ($existing) {
            return back()->with('error', 'Biaya dealer sudah ada untuk dealer ini di wilayah ini');
        }

        WilayahBiayaDealer::create([
            'wilayah_id' => $request->wilayah_id,
            'dealer_id' => $request->dealer_id,
            'adm' => $adm,
            'jasa' => $jasa,
            'stck' => $stck,
        ]);

        return back()->with('success', 'Biaya dealer berhasil ditambahkan');
    }

    public function EditWilayahBiayaDealer(Request $request, $id)
    {
        $request->validate([
            'adm' => 'required',
            'jasa' => 'required',
            'stck' => 'required',
        ]);

        // Konversi
        $adm = $this->convertCurrencyToFloat($request->adm);
        $jasa = $this->convertCurrencyToFloat($request->jasa);
        $stck = $this->convertCurrencyToFloat($request->stck);

        // Validasi numeric
        if (!is_numeric($adm) || !is_numeric($jasa) || !is_numeric($stck) ||
            $adm < 0 || $jasa < 0 || $stck < 0) {
            return back()->with('error', 'Format angka tidak valid')->withInput();
        }

        $biaya = WilayahBiayaDealer::findOrFail($id);
        $biaya->update([
            'adm' => $adm,
            'jasa' => $jasa,
            'stck' => $stck,
        ]);

        return back()->with('success', 'Biaya dealer berhasil diperbarui');
    }

    public function HapusWilayahBiayaDealer($id)
    {
        WilayahBiayaDealer::findOrFail($id)->delete();
        return back()->with('success', 'Biaya dealer berhasil dihapus');
    }

    // ==================== AJAX ENDPOINTS ====================
    public function GetWilayahByKategori($kategori_id)
    {
        $wilayahs = Wilayah::where('kategori_id', $kategori_id)
            ->orderBy('nama_wilayah')
            ->get();

        return response()->json($wilayahs);
    }

    public function GetBeranakByWilayah($wilayah_id)
    {
        $beranaks = WilayahBeranak::where('wilayah_id', $wilayah_id)
            ->orderBy('nama_wilayah_beranak')
            ->get();

        return response()->json($beranaks);
    }

    public function GetBiayaKategoriByWilayah($wilayah_id)
    {
        $biaya = WilayahBiayaKategori::with('wilayahBeranak')
            ->where('wilayah_id', $wilayah_id)
            ->get();

        return response()->json($biaya);
    }

    public function GetBiayaDealerByWilayah($wilayah_id)
    {
        $biaya = WilayahBiayaDealer::with('dealer')
            ->where('wilayah_id', $wilayah_id)
            ->get();

        return response()->json($biaya);
    }
}
