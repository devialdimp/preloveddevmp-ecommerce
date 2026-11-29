@extends('layout.welcome')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Edit Data Stok Produk</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('stokbarang.update', $stokbarang->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="text" class="form-control" name="kode" value="{{ $stokbarang->kode }}" required>
                </div>

                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ $stokbarang->nama }}" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select class="form-control" name="kategori" required>
                        <option value="">- Pilih Kategori -</option>
                        @foreach (DB::table('kategoribarang')->get() as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ $kategori->id == $stokbarang->kategori ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select class="form-control" name="idsatuan" required>
                        <option value="">- Pilih Satuan -</option>
                        @foreach (DB::table('satuans')->get() as $satuan)
                            <option value="{{ $satuan->id }}"
                                {{ $satuan->id == $stokbarang->idsatuan ? 'selected' : '' }}>
                                {{ $satuan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Stok Awal</label>
                    <input type="number" class="form-control" name="stokawal" value="{{ $stokbarang->stokawal }}" required>
                </div>

                <div class="form-group">
                    <label>Stok Akhir</label>
                    <input type="number" class="form-control" name="stokakhir" value="{{ $stokbarang->stokakhir }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" class="form-control" name="hargabeli" value="{{ $stokbarang->hargabeli }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" class="form-control" name="hargajual" value="{{ $stokbarang->hargajual }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" required>{{ $stokbarang->deskripsi }}</textarea>
                </div>

                <div class="form-group">
                    <label>Foto</label><br>
                    <div class="mb-2 d-flex gap-2">
                        @foreach (json_decode($stokbarang->foto) as $foto)
                            <img src="{{ asset('storage/' . $foto) }}" alt="Foto" width="50" height="50">
                        @endforeach
                    </div>
                    <input type="file" name="foto[]" multiple class="form-control">
                    <small class="text-muted">* Kosongkan jika tidak ingin mengubah foto</small>
                </div>

                <div class="form-group">
                    <label>Pajang</label><br>
                    <input type="radio" name="pajang" value="true"
                        {{ $stokbarang->pajang == 'true' ? 'checked' : '' }}> ON
                    <input type="radio" name="pajang" value="false"
                        {{ $stokbarang->pajang == 'false' ? 'checked' : '' }}> OFF
                </div>

                <div class="mt-3">
                    <a href="{{ url('stokbarang') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
