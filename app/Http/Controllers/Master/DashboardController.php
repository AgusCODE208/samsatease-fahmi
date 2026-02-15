<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\BiayaStck;
use App\Models\Dealer;
use App\Models\Kategori;
use App\Models\Merk;
use App\Models\Type;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function Dashboard()
    {
        // Total counts
        $totalUsers = User::count();
        $totalMerks = Merk::count();
        $totalDealers = Dealer::count();
        $totalTypes = Type::count();

        // Active users
        $activeUsers = User::where('status', 'aktif')->count();
        $inactiveUsers = User::where('status', 'nonaktif')->count();

        // User roles distribution
        $userRoles = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get()
            ->pluck('total', 'role');

        // Recent users
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Merks with dealer count
        $merksWithDealers = Merk::withCount('dealers')
            ->orderBy('nama_merk')
            ->get();

        // Stats by date (last 7 days)
        $sevenDaysAgo = Carbon::now()->subDays(7);
        $userStats = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', $sevenDaysAgo)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Dealers by merk chart data
        $dealersByMerk = DB::table('dealers')
            ->join('merks', 'dealers.merk_id', '=', 'merks.id')
            ->select('merks.nama_merk', DB::raw('count(dealers.id) as dealer_count'))
            ->groupBy('merks.id', 'merks.nama_merk')
            ->get();

        // Types stats
        $typesStats = Type::select(DB::raw('count(*) as total'),
                DB::raw('avg(pajak_normal) as avg_pajak'),
                DB::raw('max(pajak_normal) as max_pajak'),
                DB::raw('min(pajak_normal) as min_pajak'))
            ->first();

        // Top 5 types by pajak
        $topTypes = Type::with('merk', 'dealer')
            ->orderBy('pajak_normal', 'desc')
            ->take(5)
            ->get();

        // System summary
        $systemSummary = [
            'total_entities' => $totalUsers + $totalMerks + $totalDealers + $totalTypes,
            'avg_pajak' => $typesStats->avg_pajak ?? 0,
            'merk_with_most_dealers' => $merksWithDealers->sortByDesc('dealers_count')->first()->nama_merk ?? 'N/A',
            'dealer_count' => $merksWithDealers->sum('dealers_count'),
        ];

        return view('master.dashboard', compact(
            'totalUsers',
            'totalMerks',
            'totalDealers',
            'totalTypes',
            'activeUsers',
            'inactiveUsers',
            'userRoles',
            'recentUsers',
            'merksWithDealers',
            'userStats',
            'dealersByMerk',
            'typesStats',
            'topTypes',
            'systemSummary'
        ));
    }

    public function Akun()
    {
        $users = User::orderBy('id','desc')->get();

        return view('master.akun', compact('users'));
    }

    // TAMBAH USER
    public function TambahAkun(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:master,admin',
            'status'   => 'required|in:aktif,nonaktif',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);

        return back()->with('success','User berhasil ditambahkan');
    }

    // UPDATE USER
    public function EditAkun(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string',
            'role'   => 'required|in:master,admin',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $user = User::findOrFail($id);

        $data = $request->only('name','role','status');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success','User berhasil diupdate');
    }

    // HAPUS USER
    public function HapusAkun($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return back()->with('success','User berhasil dihapus');
    }

    public function biaya(Request $request)
    {
        $query = BiayaStck::with('wilayah.kategori');

        // Search berdasarkan wilayah
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('wilayah', function ($q) use ($search) {
                $q->where('nama_wilayah', 'LIKE', '%' . $search . '%');
            });
        }

        // Filter berdasarkan jenis
        if ($request->has('jenis') && !empty($request->jenis)) {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan kategori wilayah
        if ($request->has('kategori_id') && !empty($request->kategori_id)) {
            $query->whereHas('wilayah', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori_id);
            });
        }

        $biayas = $query->paginate(10)->appends($request->except('page'));
        $kategoris = Kategori::with('wilayahs')->get();
        $allKategoris = Kategori::with('wilayahs')->get(); // untuk modal

        return view('master.biaya', compact('biayas', 'kategoris', 'allKategoris'));
    }

    public function storeBiaya(Request $request)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'jenis' => 'required|in:cetak,manual',
            'harga' => 'required|numeric|min:0',
        ]);

        // Hapus titik dari harga jika ada
        $harga = str_replace('.', '', $request->harga);

        // Cek apakah sudah ada kombinasi wilayah_id dan jenis
        $cek = BiayaStck::where('wilayah_id', $request->wilayah_id)
            ->where('jenis', $request->jenis)
            ->first();

        if ($cek) {
            return redirect()->route('master.biaya.index')
                ->with('error', 'Biaya untuk wilayah & jenis ini sudah ada')
                ->withInput();
        }

        // Create dengan harga yang sudah di-format
        BiayaStck::create([
            'wilayah_id' => $request->wilayah_id,
            'jenis' => $request->jenis,
            'harga' => $harga,
        ]);

        return redirect()->route('master.biaya.index')
            ->with('success', 'Biaya STCK berhasil ditambahkan');
    }

    public function updateBiaya(Request $request, $id)
    {
        $request->validate([
            'wilayah_id' => 'required|exists:wilayahs,id',
            'jenis' => 'required|in:cetak,manual',
            'harga' => 'required|numeric|min:0',
        ]);

        // Hapus titik dari harga jika ada
        $harga = str_replace('.', '', $request->harga);

        $biaya = BiayaStck::findOrFail($id);

        // Cek apakah ada duplikat (kecuali data yang sedang diupdate)
        $cek = BiayaStck::where('wilayah_id', $request->wilayah_id)
            ->where('jenis', $request->jenis)
            ->where('id', '!=', $id)
            ->first();

        if ($cek) {
            return redirect()->route('master.biaya.index')
                ->with('error', 'Biaya untuk wilayah & jenis ini sudah ada');
        }

        $biaya->update([
            'wilayah_id' => $request->wilayah_id,
            'jenis' => $request->jenis,
            'harga' => $harga,
        ]);

        return redirect()->route('master.biaya.index')
            ->with('success', 'Biaya STCK berhasil diperbarui');
    }

    public function destroyBiaya($id)
    {
        $biaya = BiayaStck::findOrFail($id);
        $biaya->delete();

        return redirect()->route('master.biaya.index')
            ->with('success', 'Biaya STCK berhasil dihapus');
    }
}
