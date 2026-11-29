<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BelanjaController extends Controller
{
    public function index(request $request)
    {
        $idkategori = $request->query('kategori');

        if ($idkategori == 'all') {
            $stok = DB::table('stokbarang')->get();
        } elseif ($idkategori != 'all' && $idkategori != null) {
            $stok = DB::table('stokbarang')->where('kategori', $idkategori)->get();
        } else {
            $stok = DB::table('stokbarang')->get();
        }
        return view('frontend.belanja.belanjafn', ['stok' => $stok]);
    }
    public function show($id)
    {
        $barang = DB::table('stokbarang')->where('id', $id)->first();

        return view('frontend.halaman.detailproduk', compact('barang'))->with('id', $id);
    }
}
