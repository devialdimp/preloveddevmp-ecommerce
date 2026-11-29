@extends('layout.welcomefn')
@section('content')
    <div class="page-content">
        <section class="breadcrumb-option" style="background-color: #fef6f9;">
            <div class="container py-2">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="breadcrumb__text bg-white rounded shadow-sm p-4">
                            <h4 class="mb-2 fw-bold text-pink">Keranjang Belanjaan</h4>
                            <nav class="breadcrumb__links">
                                <a href="{{ url('belanja') }}" class="text-decoration-none text-secondary">Belanja</a>
                                <span class="text-dark fw-semibold">Keranjang</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tampilan Keranjang --}}
        <section class="shopping-cart spad">
            <div class="container">
                <div class="row" style="font-family: 'Segoe UI', sans-serif;">
                    <div class="col-lg-8" style="padding: 20px;">
                        <div
                            style="background: #fffafc; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 20px;">
                            <form action="{{ route('keranjang.update') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <table style="width: 100%; border-collapse: collapse;">
                                    <thead>
                                        <tr style="background-color: #fce4ec; color: #880e4f;">
                                            <th style="padding: 12px;">Produk</th>
                                            <th>Ukuran</th>
                                            <th style="width: 100px;"></th>
                                            <th>Jumlah</th>
                                            <th>Total Harga</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    @php
                                        $keranjang = DB::table('keranjangs')
                                            ->where('iduser', session('customer_id'))
                                            ->leftjoin('stokbarang', 'stokbarang.id', '=', 'keranjangs.idproduk')
                                            ->select(
                                                'keranjangs.*',
                                                'stokbarang.nama AS namaprdk',
                                                'stokbarang.foto AS foto',
                                                'stokbarang.hargajual',
                                            )
                                            ->get();
                                    @endphp
                                    <tbody>
                                        @foreach ($keranjang as $produk)
                                            <tr style="border-bottom: 1px solid #f8bbd0;">
                                                <td style="padding: 15px; display: flex; align-items: center;">
                                                    <div style="margin-right: 12px;">
                                                        @if ($produk->foto)
                                                            @foreach (json_decode($produk->foto) as $i => $path)
                                                                @php $i += 1; @endphp
                                                                @if ($i == 1)
                                                                    <img src="{{ Storage::url($path) }}" alt=""
                                                                        style="width: 80px; border-radius: 8px;">
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: bold;">{{ $produk->namaprdk }}</div>
                                                        <div style="color: #880e4f;">Rp.
                                                            {{ number_format($produk->hargajual) }}</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <select name="size[{{ $produk->id }}]"
                                                        style="padding: 5px 10px; border-radius: 6px; border: 1px solid #f48fb1;">
                                                        <option value="S" {{ $produk->size == 'S' ? 'selected' : '' }}>
                                                            S</option>
                                                        <option value="M" {{ $produk->size == 'M' ? 'selected' : '' }}>
                                                            M</option>
                                                        <option value="L" {{ $produk->size == 'L' ? 'selected' : '' }}>
                                                            L</option>
                                                        <option value="XL"
                                                            {{ $produk->size == 'XL' ? 'selected' : '' }}>XL</option>
                                                        <option value="XXL"
                                                            {{ $produk->size == 'XXL' ? 'selected' : '' }}>XXL</option>
                                                    </select>
                                                </td>
                                                <td></td>
                                                <td style="text-align: center;">{{ $produk->jumlahprdk }}</td>
                                                <td style="color: #4a148c;">Rp.
                                                    {{ number_format($produk->jumlahprdk * $produk->hargajual) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                                    <a href="{{ url('belanja') }}"
                                        style="background-color: #f8bbd0; color: #880e4f; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 500;">Lanjut
                                        Belanja</a>
                                    <button type="submit"
                                        style="background-color: #ad1457; color: white; padding: 10px 20px; border-radius: 8px; border: none;">
                                        <i class="fa fa-spinner"></i> Perbarui Keranjang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4" style="padding: 20px;">
                        <div style="margin-top: 20px; background: #fce4ec; border-radius: 12px; padding: 20px;">
                            @php
                                $totalharga = 0;
                                foreach ($keranjang as $produk) {
                                    $totalharga += $produk->jumlahprdk * $produk->hargajual;
                                }
                                $totalProduk = 0;
                                foreach ($keranjang as $produk) {
                                    $totalProduk += $produk->jumlahprdk;
                                }
                            @endphp
                            <h6 style="color: #880e4f;">Keranjang Total</h6>
                            <ul style="list-style: none; padding: 0;">
                                <li style="margin-bottom: 10px;">
                                    Subtotal ({{ $totalProduk }} produk)
                                    <span style="float: right;">Rp. {{ number_format($totalharga) }}</span>
                                </li>
                                <li style="font-weight: bold;">
                                    Total
                                    <span style="float: right;">Rp. {{ number_format($totalharga) }}</span>
                                </li>
                            </ul>
                            <a href="{{ url('checkout/' . $produk->id) }}"
                                style="display: block; margin-top: 20px; text-align: center; background-color: #c2185b; color: white; padding: 12px; border-radius: 8px; text-decoration: none;">Proses
                                untuk Checkout</a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </div>
@endsection
