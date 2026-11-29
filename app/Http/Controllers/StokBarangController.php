<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokBarangController extends Controller
{
    public function index()
    {
        // $barang = DB::table('stokbarang')->get();

        return view('backend.stokbarang.stokbarang');
    }
    public function create()
    {
        //
    }
    public function store(Request $r)
    {
        $foto = [];
        if ($r->hasFile('foto')) {
            foreach ($r->file('foto') as $file) {
                $path = $file->store('produk', 'public');
                $foto[] = $path;
            }
        }
        $stokakhir = $r->stokakhir ?? $r->stokawal;
        $barangId = DB::table('stokbarang')->insertGetId([
            'kode' => $r->kode,
            'nama' => $r->nama,
            'kategori' => $r->kategori,
            'idsatuan' => $r->idsatuan,
            'stokawal' => $r->stokawal,
            'stokakhir' => $stokakhir,
            'hargabeli' => $r->hargabeli,
            'hargajual' => $r->hargajual,
            'foto' => json_encode($foto),
            'deskripsi' => $r->deskripsi,
            'pajang' => $r->pajang,

        ]);
        return view('backend.stokbarang.stokbarang');
    }

    public function show($id)
    {
       //
    }

    public function edit($id)
    {
        $stokbarang = DB::table('stokbarang')->where('id', $id)->first();
        return view('backend.stokbarang.stokbarangedit', compact('stokbarang'));
    }
    public function update(Request $r, $id)
    {
        $stokbarang = DB::table('stokbarang')->where('id', $id)->first();
        $stokakhir = $r->stokakhir ?? $r->stokawal;

        // Proses foto: jika ada file baru di-upload
        if ($r->hasFile('foto')) {
            $fotoPaths = [];
            foreach ($r->file('foto') as $file) {
                $path = $file->store('produk', 'public');
                $fotoPaths[] = $path;
            }
            $foto = json_encode($fotoPaths);
        } else {
            // Gunakan foto lama jika tidak ada upload baru
            $foto = $stokbarang->foto;
        } 

        $x = [
            'kode' => $r->kode,
            'nama' => $r->nama,
            'kategori' => $r->kategori,
            'idsatuan' => $r->idsatuan,
            'stokawal' => $r->stokawal,
            'stokakhir' => $stokakhir,
            'hargabeli' => $r->hargabeli,
            'hargajual' => $r->hargajual,
            'foto' => $foto,
            'deskripsi' => $r->deskripsi,
            'pajang' => $r->pajang,
        ];

        DB::table('stokbarang')->where('id', $id)->update($x);

        return redirect()->route('stokbarang.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        DB::table('stokbarang')
            ->where('id', $id)
            ->delete();
        return view('backend.stokbarang.stokbarang');
    }
}
