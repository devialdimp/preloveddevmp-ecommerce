@extends('layout.welcome')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                Edit Satuan Produk
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('satuan', $satuan->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama" class="form-label">Satuan Barang</label>
                    <input type="text" class="form-control" id="nama" name="nama"
                        value="{{ old('nama', $satuan->nama) }}" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('kategori') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
