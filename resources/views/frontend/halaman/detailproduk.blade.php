@extends('layout.welcomefn')
@section('content')
    <div class="page-content">
        {{-- Gambar Detail Produk --}}
        <section class="shop-details">
            <div class="product__details__pic py-5" style="background-color: #fff5f8;">
                <div class="container">
                    <div class="row mb-4">
                        <div class="col-12">
                            <nav class="product__details__breadcrumb text-muted small">
                                <a href="{{ url('/') }}" class="text-decoration-none text-secondary">Beranda</a>
                                <a href="{{ url('belanja') }}" class="text-decoration-none text-secondary">Belanja</a>
                                <span class="text-pink fw-semibold">Detail Produk</span>
                            </nav>
                        </div>
                    </div>

                    <div class="row gx-5">
                        <div class="col-lg-3 col-md-4 mb-4">
                            <ul class="nav flex-column nav-pills gap-2" role="tablist">
                                @foreach (json_decode($barang->foto) as $i => $path)
                                    @php $i += 1; @endphp
                                    <li class="nav-item">
                                        <a class="nav-link p-1 border rounded {{ $i == 1 ? 'active' : '' }}"
                                            data-bs-toggle="pill" href="#tabs-{{ $i }}" role="tab">
                                            <div class="product__thumb__pic"
                                                style="width: 100%; height: 100px; background-image: url('{{ Storage::url($path) }}'); background-size: cover; background-position: center; border-radius: 8px;">
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="col-lg-6 col-md-8">
                            <div class="tab-content">
                                @foreach (json_decode($barang->foto) as $n => $path)
                                    @php $n += 1; @endphp
                                    <div class="tab-pane fade {{ $n == 1 ? 'show active' : '' }}"
                                        id="tabs-{{ $n }}" role="tabpanel">
                                        <div class="product__details__pic__item shadow-sm p-2 rounded"
                                            style="position: relative; display: flex; justify-content: center; align-items: center; height: 450px; background-color: white;">
                                            <img src="{{ Storage::url($path) }}" alt="Foto Produk" class="rounded"
                                                style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deskripsi Produk --}}
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm p-4">
                            <h2 class="fw-bold">{{ $barang->nama }}</h2>
                            <div class="d-flex align-items-center mb-3">
                                <div class="text-warning me-2">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>
                                <span class="text-muted">2.789 Ulasan</span>
                            </div>
                            <div class="mb-3">
                                <h3 class="text-danger fw-bold">Rp. {{ number_format($barang->hargajual) }}</h3>
                                <del class="text-muted">Rp. 599,000</del>
                            </div>
                            <p class="mb-4"><strong>Deskripsi Produk:</strong><br>{{ $barang->deskripsi }}</p>
                            <form action="{{ route('keranjang.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $barang->id }}">
                                <div class="mb-3">
                                    <label for="size" class="form-label fw-semibold">Pilih Ukuruan:</label>
                                    <br>
                                    <select class="form-select w-20" id="size" name="size" required>
                                        <option value="" disabled selected>-- Pilih Ukuran --</option>
                                        @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                            <option value="{{ $size }}">{{ $size }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <br><br>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label fw-semibold">Jumlah:</label>
                                    <input type="number" name="quantity" id="quantity" class="form-control w-25"
                                        value="1" min="1" max="{{ $barang->stokakhir }}">
                                    <small class="text-muted">Stok tersedia: {{ $barang->stokakhir }}</small>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    <i class="fas fa-shopping-cart me-2"></i>Tambahkan ke Keranjang
                                </button>
                            </form>

                            <div class="mt-4 text-center">
                                <h6 class="fw-bold text-success">Buruan sebelum kehabisan.</h6>
                                <img src="{{ asset('img/shop-details/details-payment.png') }}" alt="Payment Methods"
                                    class="img-fluid mt-2" style="max-width: 250px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>

    <!-- Produk Serupa -->
    {{-- <section class="related spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="related-title">Related Product</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="img/product/product-1.jpg">
                            <span class="label">New</span>
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Piqué Biker Jacket</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>$67.24</h5>
                            <div class="product__color__select">
                                <label for="pc-1">
                                    <input type="radio" id="pc-1">
                                </label>
                                <label class="active black" for="pc-2">
                                    <input type="radio" id="pc-2">
                                </label>
                                <label class="grey" for="pc-3">
                                    <input type="radio" id="pc-3">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="img/product/product-2.jpg">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Piqué Biker Jacket</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>$67.24</h5>
                            <div class="product__color__select">
                                <label for="pc-4">
                                    <input type="radio" id="pc-4">
                                </label>
                                <label class="active black" for="pc-5">
                                    <input type="radio" id="pc-5">
                                </label>
                                <label class="grey" for="pc-6">
                                    <input type="radio" id="pc-6">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                    <div class="product__item sale">
                        <div class="product__item__pic set-bg" data-setbg="img/product/product-3.jpg">
                            <span class="label">Sale</span>
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Multi-pocket Chest Bag</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>$43.48</h5>
                            <div class="product__color__select">
                                <label for="pc-7">
                                    <input type="radio" id="pc-7">
                                </label>
                                <label class="active black" for="pc-8">
                                    <input type="radio" id="pc-8">
                                </label>
                                <label class="grey" for="pc-9">
                                    <input type="radio" id="pc-9">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="img/product/product-4.jpg">
                            <ul class="product__hover">
                                <li><a href="#"><img src="img/icon/heart.png" alt=""></a></li>
                                <li><a href="#"><img src="img/icon/compare.png" alt="">
                                        <span>Compare</span></a></li>
                                <li><a href="#"><img src="img/icon/search.png" alt=""></a></li>
                            </ul>
                        </div>
                        <div class="product__item__text">
                            <h6>Diagonal Textured Cap</h6>
                            <a href="#" class="add-cart">+ Add To Cart</a>
                            <div class="rating">
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                                <i class="fa fa-star-o"></i>
                            </div>
                            <h5>$60.9</h5>
                            <div class="product__color__select">
                                <label for="pc-10">
                                    <input type="radio" id="pc-10">
                                </label>
                                <label class="active black" for="pc-11">
                                    <input type="radio" id="pc-11">
                                </label>
                                <label class="grey" for="pc-12">
                                    <input type="radio" id="pc-12">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    </div>
@endsection
