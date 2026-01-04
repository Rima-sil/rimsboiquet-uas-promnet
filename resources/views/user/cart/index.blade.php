@extends('user.layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Keranjang Belanja</h2>
    </div>

    @if(count($cartItems) > 0)
        <div class="row">
            <div class="col-md-8">
                @foreach($cartItems as $item)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    @if($item->produk->gambarProduk)
                                        <img src="{{ asset('storage/' . $item->produk->gambarProduk) }}" class="img-fluid rounded">
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h6 class="fw-bold">{{ $item->produk->namaProduk }}</h6>
                                    <p class="text-muted mb-0">Rp {{ number_format($item->produk->hargaProduk, 0, ',', '.') }}</p>
                                </div>
                                <div class="col-md-3">
                                    <form action="{{ route('user.cart.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group">
                                            <input type="number" name="jumlah" class="form-control" value="{{ $item->jumlah }}"
                                                min="1">
                                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <p class="fw-bold mb-0">Rp
                                        {{ number_format($item->produk->hargaProduk * $item->jumlah, 0, ',', '.') }}</p>
                                </div>
                                <div class="col-md-1">
                                    <form action="{{ route('user.cart.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">×</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-primary h4">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('user.checkout') }}" class="btn btn-custom w-100 btn-lg">Lanjut ke Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <h4 class="text-muted">Keranjang belanja kosong</h4>
            <a href="{{ route('user.dashboard') }}" class="btn btn-custom mt-3">Mulai Belanja</a>
        </div>
    @endif
@endsection