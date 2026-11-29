<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        return view('backend.satuan.satuan');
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
        DB::table('satuans')->insertGetId($x);
        return view('backend.satuan.satuan');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $satuan = DB::table('satuans')->where('id', $id)->first();
        return view('backend.satuan.satuanedit', compact('satuan'));
    }

    public function update(Request $r, $id)
    {
        $x = array(
            'nama' => $r->nama,
        );
        DB::table('satuans')
            ->where('id', $id)
            ->update($x);
        return view('backend.satuan.satuan');
    }
    public function destroy($id)
    {
        DB::table('satuans')
            ->where('id', $id)
            ->delete();
        return view('backend.satuan.satuan');
    }
}
