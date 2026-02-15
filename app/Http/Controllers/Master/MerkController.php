<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\Merk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerkController extends Controller
{
        // LIST MERK
    public function Merk(Request $request)
    {
        $merks = Merk::query()
            ->when($request->search, function ($q) use ($request) {
                $q->where('nama_merk', 'like', '%' . $request->search . '%');
            })
            ->orderBy('nama_merk')
            ->paginate(10)
            ->withQueryString(); // WAJIB biar search kebawa pagination

        return view('master.merk', compact('merks'));
    }

    // TAMBAH MERK
    public function TambahMerk(Request $request)
    {
        $request->validate([
            'nama_merk' => 'required|string|unique:merks,nama_merk',
        ], [
            'nama_merk.unique' => 'Nama merk sudah ada'
        ]);

        Merk::create([
            'nama_merk' => strtoupper(trim($request->nama_merk)),
        ]);

        return back()->with('success','Merk berhasil ditambahkan');
    }

    // UPDATE MERK
    public function EditMerk(Request $request, $id)
    {
        $request->validate([
            'nama_merk' => 'required|string|unique:merks,nama_merk,' . $id,
        ], [
            'nama_merk.unique' => 'Nama merk sudah ada'
        ]);

        $merk = Merk::findOrFail($id);
        $merk->update([
            'nama_merk' => strtoupper(trim($request->nama_merk)),
        ]);

        return back()->with('success','Merk berhasil diupdate');
    }

    // HAPUS MERK
    public function HapusMerk($id)
    {

        Merk::findOrFail($id)->delete();
        return back()->with('success','Merk berhasil dihapus');
    }
}
