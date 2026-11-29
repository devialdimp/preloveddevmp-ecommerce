<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::all();
        return view('frontend.halaman.keranjang', compact('keranjang'));
    }

    public function store(Request $request)
    {
        $iduser = session('customer_id');
        $idproduk = $request->id;
        $size = $request->size;
        $quantity = $request->quantity;
        $barangada = Keranjang::where('iduser', $iduser)
            ->where('idproduk', $idproduk)
            ->where('size', $size)
            ->first();

        if ($barangada) {
            $barangada->jumlahprdk += $quantity;
            $barangada->save();
        } else {
            $keranjang = new Keranjang();
            $keranjang->idproduk = $idproduk;
            $keranjang->iduser = $iduser;
            $keranjang->jumlahprdk = $quantity;
            $keranjang->size = $size;
            $keranjang->save();
        }
        return redirect('keranjang');
    }
    public function update(Request $request)
    {
        $sizes = $request->input('size', []);

        foreach ($sizes as $id => $size) {
            $keranjang = Keranjang::find($id);
            if ($keranjang) {
                $keranjang->size = $size;
                $keranjang->save();
            }
        }
        return redirect('keranjang');
    }
    public function checkout($id)
    {
        return view('frontend.halaman.checkout')->with('id', $id);
    }
    public function destroy($id)
    {
        DB::table('keranjangs')
            ->where('id', $id)
            ->delete();
        return redirect('keranjang');
    }
}
