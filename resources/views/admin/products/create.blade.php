@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Tambah Produk Baru</h2>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="namaProduk" class="form-control @error('namaProduk') is-invalid @enderror"
                        value="{{ old('namaProduk') }}" required>
                    @error('namaProduk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control">
                        <option value="">- Pilih Kategori -</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp) *</label>
                        <input type="number" name="hargaProduk"
                            class="form-control @error('hargaProduk') is-invalid @enderror" value="{{ old('hargaProduk') }}"
                            required min="0">
                        @error('hargaProduk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok *</label>
                        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                            value="{{ old('stok') }}" required min="0">
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi *</label>
                    <textarea name="deskripsiProduk" class="form-control @error('deskripsiProduk') is-invalid @enderror"
                        rows="4" required>{{ old('deskripsiProduk') }}</textarea>
                    @error('deskripsiProduk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Produk *</label>
                    <input type="file" name="gambarProduk" class="form-control @error('gambarProduk') is-invalid @enderror"
                        accept="image/*" required>
                    @error('gambarProduk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection