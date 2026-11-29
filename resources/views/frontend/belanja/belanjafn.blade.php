@extends('layout.welcomefn')
@section('content')
    <div class="page-content">
        <section class="breadcrumb-option"style="background-color: #fef6f9;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="breadcrumb__text bg-white rounded shadow-sm p-4">
                            <h4 class="mb-2 fw-bold text-pink">Belanja</h4>
                            <nav class="breadcrumb__links">
                                <a href="{{ url('/') }}" class="text-decoration-none text-secondary">Beranda</a>
                                <span class="text-dark fw-semibold">Belanja</span>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <section class="shop py-5" style="background-color: #fef6f9;">
            <div class="container">
                <div class="row">
                    <!-- Sidebar Kategori -->
                    <div class="col-lg-3">
                        <div class="shop__sidebar p-3 rounded"
                            style="background-color: #fff5f8; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                            <form action="#" class="mb-4">
                                <input type="text" class="form-control rounded-pill" placeholder="Cari produk...">
                            </form>
                            <h5 class="font-weight-bold mb-3">Kategori</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item bg-transparent border-0 p-1"><a
                                        href="{{ url('belanja?kategori=all') }}" class="text-dark">Semua</a></li>
                                @foreach (DB::table('kategoribarang')->get() as $menu)
                                    <li class="list-group-item bg-transparent border-0 p-1">
                                        <a href="{{ url('belanja?kategori=' . $menu->id) }}"
                                            class="text-dark">{{ $menu->nama }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Produk -->
                    <div class="col-lg-9">
                        <div class="d-flex justify-content-end align-items-center mb-2">
                            <label class="me-2 fw-semibold mb-0">Harga:</label>
                            <select class="form-select w-auto" style="min-width: 200px;">
                                <option value="asc">Terendah</option>
                                <option value="desc">Tertinggi</option>
                            </select>
                        </div>


                        <div class="row">
                            @foreach ($stok as $item => $value)
                                <div class="col-md-4 mb-4">
                                    <div class="card border-0 shadow-sm rounded-lg h-100">
                                        @php
                                            $gambar = json_decode($value->foto)[0] ?? null;
                                        @endphp
                                        @if ($gambar)
                                            <div class="d-flex justify-content-right mb-2 position-relative">
                                                <img src="{{ asset(Storage::url($gambar)) }}"
                                                    class="card-img-top rounded-top img-fluid" alt="...">
                                                <a href="{{ url('belanja/' . $value->id) }}"
                                                    class="position-absolute top-0 right-0 m-2 text-white bg-dark rounded-circle p-2">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </div>
                                        @endif
                                        <div class="card-body text-center">
                                            <h6 class="text-muted mb-1">{{ $value->nama }}</h6>
                                            <h5 class="text-danger">Rp. {{ number_format($value->hargajual) }}</h5>
                                            <button class="btn mt-3 w-100" style="background-color:#ff69b4; color:white;"
                                                data-toggle="modal" data-target="#sizeModal{{ $value->id }}">
                                                <i class="fa fa-shopping-cart"></i> Tambah ke Keranjang
                                            </button>
                                        </div>

                                    </div>
                                </div>

                                {{-- Modal Size --}}
                                <div class="modal fade" id="sizeModal{{ $value->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="sizeModalLabel{{ $value->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content rounded-lg">
                                            <form action="{{ route('keranjang.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $value->id }}">
                                                <div class="modal-header bg-light border-0">
                                                    <h5 class="modal-title">Pilih Ukuran</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Tutup">
                                                        <span>&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="mb-1"><strong>{{ $value->nama }}</strong></p>
                                                    <p class="text-muted">Rp. {{ number_format($value->hargajual) }} |
                                                        Stok: {{ $value->stokakhir }}</p>
                                                    <div class="form-group">
                                                        <label>Ukuran</label>
                                                        <br>
                                                        <select name="size" class="form-control" required>
                                                            <option value="" disabled selected>Pilih Ukuran</option>
                                                            <option value="S">S</option>
                                                            <option value="M">M</option>
                                                            <option value="L">L</option>
                                                            <option value="XL">XL</option>
                                                            <option value="XXL">XXL</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <br>
                                                        <br>
                                                        <label>Jumlah</label>
                                                        <input type="number" name="quantity" class="form-control"
                                                            value="1" min="1">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-dark">Tambahkan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination (Aktifkan jika ingin dipaje ya diksss) --}}
                        {{-- <div class="d-flex justify-content-center mt-4">
                            <nav>
                                <ul class="pagination pagination-sm">
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                    <li class="page-item"><a class="page-link" href="#">21</a></li>
                                </ul>
                            </nav>
                        </div> --}}

                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection

<script>
    function validateForm(id) {
        var sizeSelect = document.getElementById('size' + id);
        var sizeError = document.getElementById('sizeError' + id);

        if (sizeSelect.value === '') {
            sizeError.style.display = 'block';
        } else {
            sizeError.style.display = 'none';
            document.getElementById('sizeForm' + id).submit();
        }
    }
    $(document).ready(function() {
        $('.add-to-cart-btn').on('click', function() {
            var modal = $(this).closest('.modal');
            var quantity = modal.find('#quantity').val();
            modal.find('form').append('<input type="hidden" name="quantity" value="' + quantity + '">');
        });
    });
</script>
