<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiayaStck;
use App\Models\Faktur;
use App\Models\WilayahBeranak;
use App\Models\JumlahStck;
use App\Models\Kategori;
use App\Models\RekapKeuangan;
use App\Models\Stnk;
use App\Models\Proses;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    /**
     * =========================
     * HALAMAN REKAP (GET) - FIXED! TAMPILKAN FAKTUR DENGAN STNK
     * =========================
     */
    public function index(Request $request)
    {
        // =========================
        // QUERY FAKTUR - HANYA YANG SUDAH PUNYA STNK!
        // =========================
        $query = Faktur::with([
            'dealer',
            'wilayah.kategori',
            'wilayahBeranak',
            'stnk',        // WAJIB ADA! FILTER HANYA YANG PUNYA STNK
            'rekapKeuangan' // TAMBAHKAN RELASI REKAP
        ])
        // HANYA FAKTUR YANG SUDAH PUNYA STNK
        ->whereHas('stnk', function ($q) {
            $q->whereNotNull('id'); // Pastikan stnk ada
        });

        // =========================
        // FILTER STATUS REKAP
        // =========================
        if ($request->filled('status_rekap')) {
            if ($request->status_rekap === 'belum') {
                // HANYA FAKTUR YANG BELUM DIREKAP
                $query->whereNull('fakturs.rekap_keuangan_id');
            } elseif ($request->status_rekap === 'sudah') {
                // HANYA FAKTUR YANG SUDAH DIREKAP
                $query->whereNotNull('fakturs.rekap_keuangan_id');
            }
            // Jika 'semua', tampilkan semua
        } else {
            // DEFAULT: TAMPILKAN YANG BELUM DIREKAP
            $query->whereNull('fakturs.rekap_keuangan_id');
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
        // FILTER SEARCH
        // =========================
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('fakturs.nama_pemilik', 'like', "%{$search}%")
                ->orWhere('fakturs.no_mesin', 'like', "%{$search}%")
                ->orWhereHas('stnk', function ($q2) use ($search) {
                    $q2->where('no_polisi', 'like', "%{$search}%");
                })
                ->orWhereHas('dealer', function ($d) use ($search) {
                    $d->where('nama_dealer', 'like', "%{$search}%")
                        ->orWhere('nama_singkat', 'like', "%{$search}%");
                });
            });
        }

        // =========================
        // FILTER TANGGAL
        // =========================
        if ($request->filled('tanggal')) {
            $query->whereDate('fakturs.created_at', $request->tanggal);
        }

        // =========================
        // FILTER WILAYAH
        // =========================
        if ($request->filled('wilayah_id')) {
            $query->where('fakturs.wilayah_id', $request->wilayah_id);
        }

        // =========================
        // FILTER WILAYAH BERANAK
        // =========================
        if ($request->filled('wilayah_beranak_id')) {
            $query->where('fakturs.wilayah_beranak_id', $request->wilayah_beranak_id);
        }

        // =========================
        // PAGINATION
        // =========================
        $fakturs = $query->orderBy('fakturs.created_at', 'desc')
                        ->paginate(50)
                        ->withQueryString();

        // ==========================================
        // FILTER BIAYA STCK
        // ==========================================
        $biayaStckQuery = BiayaStck::with('wilayah');

        if ($request->filled('kategori_id')) {
            $biayaStckQuery->whereHas('wilayah', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            });
        }

        if ($request->filled('wilayah_id')) {
            $biayaStckQuery->where('wilayah_id', $request->wilayah_id);
        }

        $biayaStcks = $biayaStckQuery
            ->orderBy('wilayah_id')
            ->orderBy('jenis')
            ->get();

        // =========================
        // DATA FILTER DROPDOWN
        // =========================
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $wilayahs  = Wilayah::orderBy('nama_wilayah')->get();

        // =========================
        // WILAYAH BERANAK UNTUK FILTER
        // =========================
        $wilayahBeranaksForFilter = collect();
        if ($request->filled('wilayah_id')) {
            $wilayahBeranaksForFilter = WilayahBeranak::where('wilayah_id', $request->wilayah_id)
                ->orderBy('nama_wilayah_beranak')
                ->get();
        }

        // =========================
        // AMBIL SISA LAMA PER KATEGORI
        // =========================
        $sisaUangDefault = 0;

        if ($request->filled('kategori_id')) {
            $rekapTerakhir = RekapKeuangan::where('kategori_id', $request->kategori_id)
                ->latest('id')
                ->first();

            if ($rekapTerakhir) {
                $sisaUangDefault = $rekapTerakhir->sisa_uang;
            }
        }

        return view('admin.rekap', compact(
            'fakturs',
            'biayaStcks',
            'kategoris',
            'wilayahs',
            'wilayahBeranaksForFilter',
            'sisaUangDefault'
        ));
    }

    /**
     * =========================
     * SIMPAN REKAP (POST) - FIXED! BISA UPDATE REKAP YANG SUDAH ADA
     * =========================
     */
    public function store(Request $request)
    {
        // Bersihin format rupiah (hapus titik)
        $transfer   = (int) str_replace('.', '', $request->transfer ?? 0);
        $sisaLama   = (int) str_replace('.', '', $request->sisa_lama ?? 0);
        $mutasi     = (int) str_replace('.', '', $request->mutasi ?? 0);

        $request->validate([
            'tanggal'      => 'required|date',
            'kategori_id'  => 'required|exists:kategoris,id',
            'faktur_ids'   => 'required|array|min:1',
        ]);

        DB::transaction(function () use ($request, $transfer, $sisaLama, $mutasi) {

            $fakturIds = $request->faktur_ids;

            // =========================
            // AMBIL SEMUA REKAP ID DARI FAKTUR YANG DIPILIH
            // =========================
            $fakturs = Faktur::with('stnk')->whereIn('id', $fakturIds)->get();

            // KUMPULKAN SEMUA REKAP ID YANG TERKAIT
            $rekapIds = $fakturs->pluck('rekap_keuangan_id')
                        ->filter() // HILANGKAN NULL
                        ->unique()
                        ->values();

            // =========================
            // HITUNG TOTAL FAKTUR - LANGSUNG DARI FAKTUR (TANPA PROSES)
            // =========================
            $totalFaktur = 0;

            foreach ($fakturs as $faktur) {
                // ADM2 LANGSUNG DARI KOLOM FAKTUR
                $adm2 = $faktur->adm2 ?? 0;

                // AMBIL PAJAK DARI STNK JIKA ADA
                $pajak = $faktur->stnk->pajak ?? $faktur->pajak ?? 0;

                $totalFaktur += ($pajak + $adm2);
            }

            // =========================
            // SIMPAN / UPDATE REKAP
            // =========================
            if ($rekapIds->count() === 1) {
                // JIKA SEMUA FAKTUR DARI REKAP YANG SAMA, UPDATE REKAP TERSEBUT
                $rekap = RekapKeuangan::find($rekapIds->first());

                // HAPUS STCK LAMA
                JumlahStck::where('rekap_keuangan_id', $rekap->id)->delete();

                // UPDATE DATA REKAP
                $rekap->update([
                    'tanggal'      => $request->tanggal,
                    'total_faktur' => $totalFaktur,
                    'transfer'     => $transfer,
                    'sisa_lama'    => $sisaLama,
                    'mutasi'       => $mutasi,
                    'total_stck'   => 0, // AKAN DIUPDATE NANTI
                ]);
            } else {
                // JIKA CAMPURAN ATAU SEMUA BARU, BUAT REKAP BARU
                $rekap = RekapKeuangan::create([
                    'tanggal'      => $request->tanggal,
                    'kategori_id'  => $request->kategori_id,
                    'total_faktur' => $totalFaktur,
                    'transfer'     => $transfer,
                    'sisa_lama'    => $sisaLama,
                    'mutasi'       => $mutasi,
                    'total_stck'   => 0,
                    'sisa_uang'    => 0,
                    'sisa_kurang'  => 0,
                ]);

                // JIKA ADA REKAP LAMA, LEPASKAN FAKTUR DARI REKAP LAMA
                foreach ($rekapIds as $oldRekapId) {
                    Faktur::where('rekap_keuangan_id', $oldRekapId)
                        ->update(['rekap_keuangan_id' => null]);
                    Stnk::where('rekap_keuangan_id', $oldRekapId)
                        ->update(['rekap_keuangan_id' => null]);
                }
            }

            // =========================
            // HITUNG STCK
            // =========================
            $totalStck = 0;

            if ($request->has('stck')) {
                foreach ($request->stck as $biayaStckId => $data) {
                    $qty = (int) ($data['qty'] ?? 0);

                    if ($qty > 0) {
                        $biaya    = BiayaStck::findOrFail($biayaStckId);
                        $subtotal = $qty * $biaya->harga;

                        JumlahStck::create([
                            'rekap_keuangan_id' => $rekap->id,
                            'biaya_stck_id'     => $biayaStckId,
                            'qty'               => $qty,
                            'subtotal'          => $subtotal,
                        ]);

                        $totalStck += $subtotal;
                    }
                }
            }

            // =========================
            // HITUNG TOTAL AKHIR
            // =========================
            $totalWajib = $totalFaktur + $totalStck + $mutasi;
            $totalMasuk = $transfer + $sisaLama;

            $selisih = $totalMasuk - $totalWajib;

            $rekap->update([
                'total_stck'  => $totalStck,
                'sisa_uang'   => $selisih >= 0 ? $selisih : 0,
                'sisa_kurang' => $selisih < 0 ? abs($selisih) : 0,
            ]);

            // =========================
            // UPDATE FAKTURS - TANDAI SUDAH DIREKAP!
            // =========================
            foreach ($fakturs as $faktur) {
                // UPDATE LANGSUNG KE TABEL FAKTURS
                $faktur->update([
                    'rekap_keuangan_id' => $rekap->id
                ]);

                // UPDATE STNK JUGA
                if ($faktur->stnk) {
                    $faktur->stnk->update(['rekap_keuangan_id' => $rekap->id]);
                }
            }
        });

        return redirect()->route('admin.rekap.index', [
            'kategori_id' => $request->kategori_id,
            'status_rekap' => 'sudah' // LANGSUNG TAMPILKAN YANG SUDAH DIREKAP
        ])->with('success', 'Rekap keuangan berhasil disimpan');
    }

    /**
     * =========================
     * GET WILAYAH BERANAK (AJAX)
     * =========================
     */
    public function getWilayahBeranak(Request $request)
    {
        $wilayahId = $request->wilayah_id;

        if (!$wilayahId) {
            return response()->json([
                'wilayahBeranaks' => []
            ]);
        }

        $wilayahBeranaks = WilayahBeranak::where('wilayah_id', $wilayahId)
            ->orderBy('nama_wilayah_beranak')
            ->get(['id', 'nama_wilayah_beranak']);

        return response()->json([
            'wilayahBeranaks' => $wilayahBeranaks
        ]);
    }

    /**
     * =========================
     * GET STCK BERDASARKAN FILTER (AJAX)
     * =========================
     */
    public function getStckByFilter(Request $request)
    {
        $query = BiayaStck::with('wilayah');

        if ($request->filled('kategori_id')) {
            $query->whereHas('wilayah', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            });
        }

        if ($request->filled('wilayah_id')) {
            $query->where('wilayah_id', $request->wilayah_id);
        }

        $biayaStcks = $query->orderBy('wilayah_id')->orderBy('jenis')->get();

        $formatted = $biayaStcks->map(function ($item) {
            $tipeLabel = $item->jenis == 'cetak' ? 'CETAK' : 'MANUAL';

            return [
                'id' => $item->id,
                'text' => "[{$tipeLabel}] " . ($item->wilayah->nama_wilayah ?? 'Umum') . " - Rp " . number_format($item->harga, 0, ',', '.'),
                'harga' => $item->harga,
                'wilayah' => $item->wilayah->nama_wilayah ?? 'Umum',
                'tipe' => $item->jenis,
                'tipe_label' => $tipeLabel,
            ];
        });

        return response()->json($formatted);
    }
}
