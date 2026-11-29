@extends('layout.welcomefn')
@section('content')
    <div class="page-content">

        <section class="breadcrumb-option" style="background-color: #fef6f9;">
            <div class="container py-2">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="breadcrumb__text bg-white rounded shadow-sm p-4">
                            <h4 class="mb-2 fw-bold text-pink">Check Out</h4>
                            <nav class="breadcrumb__links">
                                <a href="{{ url('keranjang') }}" class="text-decoration-none text-secondary">Keranjang</a>
                                <span class="text-dark fw-semibold">Check Out</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Checkout Section Begin -->
        <section class="checkout spad">
            <div class="container">
                <div class="checkout__form">
                    @php
                        $cart = DB::table('keranjangs')
                            ->where('iduser', session('customer_id'))
                            ->leftjoin('stokbarang', 'stokbarang.id', '=', 'keranjangs.idproduk')
                            ->select(
                                'keranjangs.*',
                                'stokbarang.nama AS namaprdk',
                                'stokbarang.foto AS foto',
                                'stokbarang.hargajual',
                                'stokbarang.id AS idbarang',
                            )
                            ->get();
                    @endphp
                    <form action="{{ url('checkout') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="iduser" value="{{ session('customer_id') }}">


                        <div class="row" style="font-family: 'Poppins', sans-serif;">
                            {{-- Card Detail Penagihan --}}
                            <div class="col-lg-8 col-md-6"
                                style="padding: 20px; background-color: #fff0f5; border-radius: 12px; border: 2px solid #f3c4d1; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
                                <h6 class="checkout__title"
                                    style="font-weight: 700; color: #d63384; margin-bottom: 25px; font-size: 20px; border-bottom: 2px dashed #d63384; padding-bottom: 8px;">
                                    Detail Penagihan
                                </h6>

                                <div class="checkout__input" style="margin-bottom: 20px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #444;">👤
                                        Nama<span style="color: red;">*</span></label>
                                    <input type="text" value="{{ session('log_name') }}" readonly
                                        style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid #d63384; background: #fff; font-size: 15px; color: #555;">

                                    <label style="display: block; font-weight: 600; margin: 20px 0 8px; color: #444;">🏠
                                        Alamat<span style="color: red;">*</span></label>
                                    <input type="text" value="{{ session('log_address') }}" readonly
                                        style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid #d63384; background: #fff; font-size: 15px; color: #555;">
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="checkout__input" style="margin-bottom: 20px;">
                                            <label
                                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #444;">📞
                                                No. HP<span style="color: red;">*</span></label>
                                            <input type="text" value="{{ session('log_phone') }}" readonly
                                                style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid #d63384; background: #fff; font-size: 15px; color: #555;">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="checkout__input" style="margin-bottom: 20px;">
                                            <label
                                                style="display: block; font-weight: 600; margin-bottom: 8px; color: #444;">📧
                                                Email<span style="color: red;">*</span></label>
                                            <input type="text" value="{{ session('log_mail') }}" readonly
                                                style="width: 100%; padding: 12px; border-radius: 8px; border: 1.5px solid #d63384; background: #fff; font-size: 15px; color: #555;">
                                        </div>
                                    </div>
                                    <div style="text-align: center; margin-top: 15px;">
                                        <p style="font-style: italic; color: #555;">*Hubungi admin jika ingin melakukan
                                            perubahan alamat lengkap.</p>
                                    </div>
                                </div>
                            </div>


                            <!-- Card Detail Pesanan -->
                            <div class="col-lg-4 col-md-6">
                                <div
                                    style="background: #fff0f5; border-radius: 16px; padding: 25px; box-shadow: 0 4px 8px rgba(220, 100, 140, 0.15); font-family: 'Poppins', sans-serif;">
                                    <h4 style="color: #c71585; font-weight: 600; margin-bottom: 20px; border-bottom: 2px dashed #d63384; padding-bottom: 8px;">Detail Pesanan</h4>

                                    <div
                                        style="font-weight: 500; border-bottom: 1px solid #f2d3d8; padding-bottom: 10px; margin-bottom: 15px;">
                                        Produk <span style="float: right;">Total</span>
                                    </div>

                                    <ul style="list-style: none; padding: 0; margin-bottom: 20px;">
                                        @php $subtotal = 0; @endphp
                                        @foreach ($cart as $value)
                                            @php
                                                $totalharga = $value->jumlahprdk * $value->hargajual;
                                                $subtotal += $totalharga;
                                            @endphp
                                            <input type="hidden" name="idbarang" value="{{ $value->idbarang }}">
                                            <input type="hidden" name="idkeranjang" value="{{ $value->id }}">
                                            <li style="margin-bottom: 10px; color: #333;">
                                                <span>{{ $value->namaprdk }} x {{ $value->jumlahprdk }}</span>
                                                <span style="float: right; color: #d63384;">Rp
                                                    {{ number_format($value->hargajual) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <ul style="list-style: none; padding-top: 10px; border-top: 1px dashed #e9b9c5;">
                                        <li style="font-weight: bold; font-size: 16px;">
                                            Total Pesanan:
                                            <span style="float: right; color: #b8005f;">Rp
                                                {{ number_format($subtotal) }}</span>
                                            <input type="hidden" name="totalharga" value="{{ $subtotal }}">
                                        </li>
                                    </ul>

                                    <div style="margin: 20px 0;">
                                        <p style="font-weight: 500; margin-bottom: 5px;">Info Rekening:</p>
                                        <p style="margin: 0 0 5px;"><strong>a.n AYE</strong></p>
                                        <ul style="margin: 0; padding-left: 16px;">
                                            <li>BCA: 02420942</li>
                                            <li>Dana: 082145782316</li>
                                        </ul>
                                    </div>

                                    <div style="margin-top: 20px;">
                                        <label for="foto"
                                            style="font-weight: 500; display: block; margin-bottom: 6px;">Upload Bukti
                                            Pembayaran:</label>
                                        <img class="img-thumbnail mx-auto d-block" id="previewImage"
                                            src="{{ asset('backend/asset/images/photo.png') }}" alt="Preview"
                                            style="max-width: 100%; max-height: 200px; border-radius: 12px; margin-bottom: 10px;">
                                        <input type="file" name="bukti" class="form-control" id="foto" required
                                            multiple style="border-radius: 8px; padding: 8px;">
                                    </div>

                                    <div style="margin-top: 20px;">
                                        <label for="centang" style="font-size: 14px; display: block;">
                                            <input type="checkbox" id="centang"
                                                onchange="document.getElementById('confirm-order-btn').disabled = !this.checked;"
                                                style="margin-right: 8px;">
                                            Konfirmasi jika pesanan sudah sesuai.
                                        </label>
                                    </div>

                                    <button type="submit" id="confirm-order-btn" disabled
                                        style="margin-top: 20px; background-color: #d63384; color: white; border: none; padding: 12px 20px; border-radius: 10px; width: 100%; font-weight: bold; cursor: pointer;">
                                        Konfirmasi Pesanan
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </section>
    </div>
    <script>
        document.getElementById('foto').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('centang').addEventListener('change', function() {
            const confirmOrderBtn = document.getElementById('confirm-order-btn');
            confirmOrderBtn.disabled = !this.checked;
        });
    </script>
@endsection
