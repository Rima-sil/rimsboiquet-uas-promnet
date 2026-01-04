@extends('user.layouts.app')

@section('title', 'Katalog Produk')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Katalog Produk</h2>
        <p class="text-muted">Temukan bunga impian Anda</p>
    </div>

    <!-- Search & Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('user.dashboard') }}" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-custom w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Grid -->
    @if(count($produks) > 0)
        <div class="row g-4">
            @foreach($produks as $produk)
                <div class="col-md-3">
                    <div class="card h-100">
                        @if($produk->gambarProduk)
                            <img src="{{ asset('storage/' . $produk->gambarProduk) }}" class="product-img"
                                alt="{{ $produk->namaProduk }}">
                        @else
                            <div class="product-img" style="background: var(--pastel-pink);"></div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold">{{ $produk->namaProduk }}</h6>
                            <p class="text-muted small">{{ $produk->category->nama_kategori ?? 'Uncategorized' }}</p>
                            <h5 class="text-primary mb-3">Rp {{ number_format($produk->hargaProduk, 0, ',', '.') }}</h5>
                            <div class="mt-auto">
                                <a href="{{ route('user.products.show', $produk->id) }}" class="btn btn-custom w-100">Lihat
                                    Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $produks->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <p class="text-muted">Tidak ada produk ditemukan</p>
        </div>
    @endif
@endsection