<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index()
    {
        return view('backend.kategori.kategori');
    }
    public function create()
    {
        //
    }
    public function store(Request $r)
    {
        $x = array(
            'nama' => $r->nama,
        );
        DB::table('kategoribarang')->insertGetId($x);
        return redirect('kategori');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $kategori = DB::table('kategoribarang')->where('id', $id)->first();
        return view('backend.kategori.kategoriedit', compact('kategori'));
    }

    public function update(Request $r, $id)
    {
        $x = array(
            'nama' => $r->nama,
        );
        DB::table('kategoribarang')
            ->where('id', $id)
            ->update($x);
        return redirect('kategori');
    }
    public function destroy($id)
    {
        DB::table('kategoribarang')
            ->where('id', $id)
            ->delete();
        return redirect('kategori');
    }
}
