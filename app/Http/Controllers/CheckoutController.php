<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        return view('frontend.halaman.checkout');
    }

    public function store(Request $request)
    {
        $iduser = session('customer_id');
        $noresi = 'DB-' . Carbon::now();
        $bukti = $request->file('bukti')->store('public/checkout');

        // ngambil semua barang dari keranjang untuk iduser tertentu
        $keranjangItems = DB::table('keranjangs')
            ->where('iduser', $iduser)
            ->join('stokbarang', 'stokbarang.id', '=', 'keranjangs.idproduk')
            ->select(
                'keranjangs.*',
                'stokbarang.nama AS namaprdk',
                'stokbarang.hargajual',
                'stokbarang.id AS idbarang'
            )
            ->get();

        foreach ($keranjangItems as $item) {
            $checkoutData = [
                'idbarang' => $item->idbarang,
                'idkeranjang' => $item->id,
                'iduser' => $iduser,
                'noresi' => $noresi,
                'totalharga' => $item->jumlahprdk * $item->hargajual,
                'waktu' => Carbon::now(),
                'bukti' => $bukti,
                'status' => "Pending",
            ];

            // Simpan data ke tabel checkouts dan dapatkan ID checkout baru
            $checkoutId = DB::table('checkouts')->insertGetId($checkoutData);

            // Data untuk tabel mutasis
            $mutasiData = [
                'nobukti' => $noresi,
                'idstok' => $item->idbarang,
                'tgl' => Carbon::now(),
                'idsize' => 0, // Asumsikan 0 jika tidak ada informasi ukuran
                'jumprdk' => $item->jumlahprdk,
                'masukkeluar' => 'Keluar', // Negatif untuk pengurangan stok (keluar)
                'hrga' => $item->hargajual,
                'keterangan' => 'Penjualan Barang',
            ];

            // Simpan data ke tabel mutasis
            DB::table('mutasis')->insert($mutasiData);
        }

        // kembalikan ke halaman pesanansaya setelah data berhasil disimpan
        return redirect('/pesanansaya');
    }
}
