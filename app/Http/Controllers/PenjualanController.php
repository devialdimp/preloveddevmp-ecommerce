<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PenjualanController extends Controller
{
    public function index()
    {
        return view('backend.transaksi.penjualan');
    }
    public function updatePesanan(Request $r, $id)
    {
        $currentStatus = DB::table('checkouts')->where('id', $id)->value('status');
        // Update status
        $x = array(
            'status' => $r->status,
        );
        DB::table('checkouts')
            ->where('id', $id)
            ->update($x);

        if ($r->status == 'Dikonfirmasi') {
            $idkeranjang = DB::table('checkouts')->where('id', $id)->value('idkeranjang');

            $cartItems = DB::table('keranjangs')->where('id', $idkeranjang)->get();

            foreach ($cartItems as $item) {
                DB::table('stokbarang')
                    ->where('id', $item->idproduk)
                    ->decrement('stokakhir', $item->jumlahprdk);
            }
        }
        return redirect('penjualan');
    }
}
