@extends('layout.welcome')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                Stok Produk
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-default">
                        Tambahkan Data
                    </button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="text-center">
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th>
                                <div style="width :80px">
                                    Stok Awal
                                </div>
                            </th>
                            <th>
                                <div style="width :80px">
                                    Stok Akhir
                                </div>
                            </th>
                            <th>
                                <div style="width :80px">
                                    Harga Beli
                                </div>
                            </th>
                            <th>
                                <div style="width :80px">
                                    Harga Jual
                                </div>
                            </th>
                            <th>Foto</th>
                            <th>Deskripsi</th>
                            <th>Pajang</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <?php
                    $no = 1;
                    $rec = DB::table('stokbarang')->leftjoin('kategoribarang', 'stokbarang.kategori', '=', 'kategoribarang.id')->leftjoin('satuans', 'stokbarang.idsatuan', '=', 'satuans.id')->select('stokbarang.*', 'kategoribarang.nama AS kategori', 'satuans.nama AS satuan')->get();
                    ?>
                    <tbody class="text-center">
                        @foreach ($rec as $key => $value)
                            <tr>
                                <td>{{ $no++ }}</td>

                                <td>
                                    <div style="width: 50px">
                                        {{ $value->kode }}
                                    </div>
                                </td>
                                <td>
                                    <div style="width: 150px">
                                        {{ $value->nama }}
                                    </div>
                                </td>
                                <td>{{ $value->kategori }}</td>
                                <td>{{ $value->satuan }}</td>
                                <td>
                                    <div style="width: 100px">
                                        {{ $value->stokawal }}
                                    </div>
                                </td>
                                <td>
                                    <div style="width: 100px">
                                        {{ $value->stokakhir }}
                                    </div>
                                </td>

                                <td>
                                    <div style="width: 100px">
                                        {{ number_format($value->hargabeli) }}
                                    </div>
                                </td>
                                <td>
                                    <div style="width: 100px">
                                        {{ number_format($value->hargajual) }}
                                    </div>
                                </td>
                                <td>
                                    <div id="previewContainer" class="preview-container" style="display: flex; gap: 10px">
                                        @foreach (json_decode($value->foto) as $foto)
                                            <img src="{{ asset(Storage::url($foto)) }}" alt="Foto Barang" width="50"
                                                height="50">
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div style="width: 100px" class="text-center">{{ $value->deskripsi }}</div>
                                </td>
                                <td>
                                    @if ($value->pajang == 'true')
                                        <div class="text-center">
                                            <button class="btn btn-success">On</button>
                                        </div>
                                    @else
                                        <div class="text-center">
                                            <button class="btn btn-danger">Off</button>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">
                                        <a class="btn btn-primary" href="{{ route('stokbarang.edit', $value->id) }}">
                                            <i class="	bi bi-pencil-square"></i></a>
                                        <form id="deleteForm_{{ $value->id }}"
                                            action="{{ url('stokbarang', $value->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="button"
                                                onclick="confirmDelete('{{ $value->id }}')">
                                                <i class="bi bi-x-circle-fill   "></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-default">
        <div class="modal-dialog">
            <form method="post" action="{{ url('stokbarang') }}" class="modal-content" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Form Tambah Data</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <label for=>Kode</label><br>
                        <input class="form-control" type="text" name="kode" required><br>
                        <label for=>Nama</label><br>
                        <input class="form-control" type="text" name="nama"><br>
                        <div>
                            <label for=>Kategori</label>
                            <select type="select" class="form-control" id="exampleInputEmail1" name="kategori" required>
                                <option>-Pilih Kategori-</option>
                                <?php
                                $kategori = DB::table('kategoribarang')->get();
                                ?>
                                @foreach ($kategori as $row)
                                    <option value="{{ $row->id }}">{{ $row->nama }}</option>
                                @endforeach
                            </select><br>
                        </div>
                        <div>
                            <label for=>Satuan</label>
                            <select type="select" class="form-control" id="exampleInputEmail1" name="idsatuan" required>
                                <option>-Pilih Kategori-</option>
                                <?php
                                $satuan = DB::table('satuans')->get();
                                ?>
                                @foreach ($satuan as $row)
                                    <option value="{{ $row->id }}">{{ $row->nama }}</option>
                                @endforeach
                            </select><br>
                        </div>
                        <label for=>Stok Awal</label><br>
                        <input class="form-control" type="text" name="stokawal" required><br>
                        {{-- <label for=>Stok Akhir</label><br>
                        <input class="form-control" type="text" name="stokakhir" required><br> --}}
                        <label for=>Harga Beli</label><br>
                        <input class="form-control" type="text" name="hargabeli" required><br>
                        <label for=>Harga Jual</label><br>
                        <input class="form-control" type="text" name="hargajual" required><br>
                        <div class="form-group">
                            <img class="img-thumbnail mx-auto d-block" id="previewImage"
                                src="{{ asset('backend/asset/images/photo.png') }}" alt="Preview"
                                style="max-width: 100%; max-height: 200px;">
                            <label for="exampleInputEmail1">Foto</label>
                            <input type="file" class="form-control" name="foto[]" id="foto" required multiple>
                        </div>
                        <label for=>Deskripsi</label><br>
                        <textarea class="form-control" type="text" name="deskripsi" required></textarea>
                        <label for=>Pajang</label><br>
                        <div class="toggle-container">
                            <input type="radio" id="toggle-on" name="pajang" value="true" required>
                            <label for="toggle-on" class="toggle-label toggle-label-on">
                                <i class="fas fa-power-off"></i> ON
                            </label>
                            <input type="radio" id="toggle-off" name="pajang" value="false" required>
                            <label for="toggle-off" class="toggle-label toggle-label-off">
                                <i class="fas fa-power-off"></i> OFF
                            </label>
                        </div>
                        <br>
                        <br>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="Submit" value="Submit" class="btn btn-success">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function previewImage(input) {
            var preview = document.getElementById('previewImage');
            preview.style.display = 'block';

            var reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
            };

            reader.readAsDataURL(input.files[0]);
        }

        // Menghubungkan fungsi previewImage dengan perubahan pada input file
        document.getElementById('foto').addEventListener('change', function() {
            previewImage(this);
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Anda yakin ingin Menghapusnya ?',
                text: 'Jika dihapus, Tidak dapat dikembalikan !',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form with unique ID
                    document.getElementById('deleteForm_' + id).submit();
                }
                // #d33
            });
        }
    </script>
@endsection
