<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Log;
use App\Models\Merk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealerController extends Controller
{
    public function Dealer(Request $request)
    {
        // ambil input
        $search  = $request->search;
        $merkId  = $request->merk;

        // query utama
        $dealers = Dealer::with('merk')

            // SEARCH
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_dealer', 'like', "%{$search}%")
                    ->orWhere('nama_singkat', 'like', "%{$search}%");
                });
            })

            // FILTER MERK
            ->when($merkId, function ($query) use ($merkId) {
                $query->where('merk_id', $merkId);
            })

            // SORTING
            ->orderBy('id', 'desc')

            // PAGINATION
            ->paginate(25)

            // AGAR QUERY TIDAK HILANG SAAT PINDAH PAGE
            ->appends($request->query());

        // data merk untuk dropdown
        $merks = Merk::orderBy('nama_merk')->get();

        return view('master.dealer', compact(
            'dealers',
            'merks',
            'search',
            'merkId'
        ));
    }


    public function TambahDealer(Request $request)
    {
        $request->validate([
            'merk_id'     => 'required|exists:merks,id',
            'nama_dealer' => 'required|string',
            'nama_singkat'=> 'nullable|string'
        ]);

        // CEK DOUBLE DEALER DALAM MERK YANG SAMA
        $cek = Dealer::where('merk_id', $request->merk_id)
                     ->where('nama_dealer', $request->nama_dealer)
                     ->exists();

        if ($cek) {
            return back()->withErrors('Dealer sudah ada pada merk tersebut');
        }

        Dealer::create($request->all());

        return redirect()->route('master.dealers.index')
            ->with('success','Dealer berhasil ditambahkan');
    }

    public function EditDealer(Request $request, $id)
    {
        $dealer = Dealer::findOrFail($id);

        $request->validate([
            'merk_id'     => 'required|exists:merks,id',
            'nama_dealer' => 'required|string',
            'nama_singkat'=> 'nullable|string'
        ]);

        $cek = Dealer::where('merk_id', $request->merk_id)
                     ->where('nama_dealer', $request->nama_dealer)
                     ->where('id','!=',$id)
                     ->exists();

        if ($cek) {
            return back()->withErrors('Dealer sudah ada pada merk tersebut');
        }

        $dealer->update($request->all());

        return redirect()->route('master.dealers.index')
            ->with('success','Dealer berhasil diupdate');
    }

    public function HapusDealer($id)
    {

        Dealer::findOrFail($id)->delete();

        return back()->with('success','Dealer berhasil dihapus');
    }
}
