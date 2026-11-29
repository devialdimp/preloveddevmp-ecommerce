@extends('layout.welcome')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                Edit Kategori Produk
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('kategori', $kategori->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama" class="form-label">Kategori Produk</label>
                    <input type="text" class="form-control" id="nama" name="nama"
                        value="{{ old('nama', $kategori->nama) }}" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ url('kategori') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
