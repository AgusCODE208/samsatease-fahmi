<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Log;
use App\Models\Merk;
use App\Models\Type;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TypeController extends Controller
{
    public function Type(Request $request)
    {
        $query = Type::with(['merk', 'dealer'])->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $query->where('nama_type', 'like', '%' . $request->search . '%');
        }

        // 🏷️ FILTER MERK
        if ($request->filled('merk')) {
            $query->where('merk_id', $request->merk);
        }

        // 🏢 FILTER DEALER (OPTIONAL TAPI DISARANKAN)
        if ($request->filled('dealer')) {
            $query->where('dealer_id', $request->dealer);
        }

        // 📄 PAGINATION
        $types = $query->paginate(25)->withQueryString();

        // DATA MASTER
        $merks   = Merk::orderBy('nama_merk')->get();
        $dealers = Dealer::orderBy('nama_dealer')->get();

        return view('master.type', compact('types', 'merks', 'dealers'));
    }


    public function TambahType(Request $request)
    {
        $request->validate([
            'merk_id'      => 'required|exists:merks,id',
            'dealer_id'    => 'nullable|exists:dealers,id',
            'nama_type'    => 'required|string',
            'pajak_normal' => 'required|numeric|min:0'
        ]);

        $cek = Type::where('merk_id', $request->merk_id)
                   ->where('dealer_id', $request->dealer_id)
                   ->where('nama_type', $request->nama_type)
                   ->exists();

        if ($cek) {
            return back()->withErrors('Type sudah ada pada merk & dealer tersebut');
        }

        Type::create($request->all());

        return redirect()->route('master.types.index')
            ->with('success','Type berhasil ditambahkan');
    }

    public function EditType(Request $request, $id)
    {
        $type = Type::findOrFail($id);

        $request->validate([
            'merk_id'      => 'required|exists:merks,id',
            'dealer_id'    => 'nullable|exists:dealers,id',
            'nama_type'    => 'required|string',
            'pajak_normal' => 'required|numeric|min:0'
        ]);

        $cek = Type::where('merk_id', $request->merk_id)
                   ->where('dealer_id', $request->dealer_id)
                   ->where('nama_type', $request->nama_type)
                   ->where('id','!=',$id)
                   ->exists();

        if ($cek) {
            return back()->withErrors('Type sudah ada pada merk & dealer tersebut');
        }

        $type->update($request->all());

        return redirect()->route('master.types.index')
            ->with('success','Type berhasil diupdate');
    }

    public function HapusType($id)
    {
        Type::findOrFail($id)->delete();

        return back()->with('success','Type berhasil dihapus');
    }
}
