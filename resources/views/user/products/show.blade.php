@extends('user.layouts.app')

@section('title', 'Detail Produk')

@section('content')
    <div class="row">
        <div class="col-md-5">
            <div class="card">
                @if($produk->gambarProduk)
                    <img src="{{ asset('storage/' . $produk->gambarProduk) }}" class="card-img-top"
                        alt="{{ $produk->namaProduk }}" style="height: 400px; object-fit: cover;">
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <h2 class="fw-bold">{{ $produk->namaProduk }}</h2>
            <p class="text-muted">{{ $produk->category->nama_kategori ?? 'Uncategorized' }}</p>

            <h3 class="text-primary mb-4">Rp {{ number_format($produk->hargaProduk, 0, ',', '.') }}</h3>

            <div class="mb-4">
                <h5>Deskripsi</h5>
                <p>{{ $produk->deskripsiProduk }}</p>
            </div>

            <div class="mb-4">
                <p><strong>Stok:</strong> {{ $produk->stok }} tersedia</p>
            </div>

            @if($produk->stok > 0)
                <form action="{{ route('user.cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                    <div class="row align-items-end">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1" max="{{ $produk->stok }}">
                        </div>
                        <div class="col-md-8 mb-3">
                            <button type="submit" class="btn btn-custom btn-lg w-100">🛒 Tambah ke Keranjang</button>
                        </div>
                    </div>
                </form>
            @else
                <div class="alert alert-warning">Produk ini sedang habis</div>
            @endif

            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary mt-3">Kembali ke Katalog</a>
        </div>
    </div>
@endsection