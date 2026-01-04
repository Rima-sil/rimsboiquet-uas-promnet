@extends('user.layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Checkout</h2>
    </div>

    <form action="{{ route('user.checkout.process') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-7">
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Penerima *</label>
                            <input type="text" name="nama_penerima"
                                class="form-control @error('nama_penerima') is-invalid @enderror"
                                value="{{ old('nama_penerima') }}" required>
                            @error('nama_penerima')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon *</label>
                            <input type="text" name="nomor_telepon"
                                class="form-control @error('nomor_telepon') is-invalid @enderror"
                                value="{{ old('nomor_telepon') }}" required>
                            @error('nomor_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap *</label>
                            <textarea name="alamat_pengiriman"
                                class="form-control @error('alamat_pengiriman') is-invalid @enderror" rows="4"
                                required>{{ old('alamat_pengiriman') }}</textarea>
                            @error('alamat_pengiriman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                            <small class="text-muted">Contoh: Kirim sore hari, jangan terlalu pagi</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item->produk->namaProduk }} ({{ $item->jumlah }}x)</span>
                                <span>Rp {{ number_format($item->produk->hargaProduk * $item->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-primary h4">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-custom w-100 btn-lg">Buat Pesanan</button>
                <a href="{{ route('user.cart.index') }}" class="btn btn-outline-secondary w-100 mt-2">Kembali ke
                    Keranjang</a>
            </div>
        </div>
    </form>
@endsection