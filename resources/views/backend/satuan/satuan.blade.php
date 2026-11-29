@extends('layout.welcome')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                Satuan Produk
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
                            <th>Satuan Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <?php
                    $no = 1;
                    $rec = DB::table('satuans')->get();
                    ?>
                    <tbody class="text-center">
                        @foreach ($rec as $key => $value)
                            <tr>
                                <td> {{ $no++ }}</td>
                                <td>{{ $value->nama }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a class="btn btn-primary" href="{{ route('satuan.edit', $value->id) }}">
                                            <i class="bi bi-pencil-square"></i></a>
                                        <form id="deleteForm_{{ $value->id }}"
                                            action="{{ url('satuan', $value->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="button"
                                                onclick="confirmDelete('{{ $value->id }}')">
                                                <i class="bi bi-x-circle-fill"></i>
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
            <form method="post" action="{{ url('satuan') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Form Tambah Data</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <label for=>Satuan Produk</label><br>
                        <input class="form-control" type="text" name="nama" required><br>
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
