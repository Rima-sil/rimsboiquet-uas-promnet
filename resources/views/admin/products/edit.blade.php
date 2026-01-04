@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Edit Produk</h2>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk *</label>
                    <input type="text" name="namaProduk" class="form-control @error('namaProduk') is-invalid @enderror"
                        value="{{ old('namaProduk', $product->namaProduk) }}" required>
                    @error('namaProduk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control">
                        <option value="">- Pilih Kategori -</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp) *</label>
                        <input type="number" name="hargaProduk"
                            class="form-control @error('hargaProduk') is-invalid @enderror"
                            value="{{ old('hargaProduk', $product->hargaProduk) }}" required min="0">
                        @error('hargaProduk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok *</label>
                        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
                            value="{{ old('stok', $product->stok) }}" required min="0">
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi *</label>
                    <textarea name="deskripsiProduk" class="form-control @error('deskripsiProduk') is-invalid @enderror"
                        rows="4" required>{{ old('deskripsiProduk', $product->deskripsiProduk) }}</textarea>
                    @error('deskripsiProduk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if($product->gambarProduk)
                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini</label><br>
                        <img src="{{ asset('storage/' . $product->gambarProduk) }}" width="200" class="rounded">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Ganti Gambar</label>
                    <input type="file" name="gambarProduk" class="form-control @error('gambarProduk') is-invalid @enderror"
                        accept="image/*">
                    @error('gambarProduk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection