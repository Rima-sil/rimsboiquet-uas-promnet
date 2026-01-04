@extends('admin.layouts.app')

@section('title', 'Kelola Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Kelola Produk</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if(count($produks) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produks as $produk)
                                <tr>
                                    <td>
                                        @if($produk->gambarProduk)
                                            <img src="{{ asset('storage/' . $produk->gambarProduk) }}" width="60" class="rounded">
                                        @endif
                                    </td>
                                    <td>{{ $produk->namaProduk }}</td>
                                    <td>{{ $produk->category->nama_kategori ?? '-' }}</td>
                                    <td>Rp {{ number_format($produk->hargaProduk, 0, ',', '.') }}</td>
                                    <td>{{ $produk->stok }}</td>
                                    <td>
                                        <a href="{{ route('admin.products.edit', $produk->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.products.destroy', $produk->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $produks->links() }}
            @else
                <p class="text-center text-muted">Belum ada produk</p>
            @endif
        </div>
    </div>
@endsection