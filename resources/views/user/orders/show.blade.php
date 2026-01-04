@extends('user.layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Detail Pesanan</h2>
        <p class="text-muted">{{ $order->nomor_pesanan }}</p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Item Pesanan</h5>
                </div>
                <div class="card-body">
                    @foreach($order->orderItems as $item)
                        <div class="d-flex mb-3 pb-3 border-bottom">
                            <div class="me-3">
                                @if($item->produk->gambarProduk)
                                    <img src="{{ asset('storage/' . $item->produk->gambarProduk) }}" width="80" class="rounded">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold">{{ $item->produk->namaProduk }}</h6>
                                <p class="text-muted mb-1">{{ $item->jumlah }} x Rp
                                    {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
                                <p class="fw-bold mb-0">Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach

                    <div class="text-end">
                        <h5>Total: <span class="text-primary">Rp
                                {{ number_format($order->total_harga, 0, ',', '.') }}</span></h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Status Pesanan</h5>
                </div>
                <div class="card-body text-center">
                    <span
                        class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'selesai' ? 'success' : 'primary') }} fs-5 px-4 py-2">
                        {{ ucfirst($order->status) }}
                    </span>
                    <p class="small text-muted mt-3">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Pengiriman</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Penerima:</strong> {{ $order->nama_penerima }}</p>
                    <p class="mb-2"><strong>Telepon:</strong> {{ $order->nomor_telepon }}</p>
                    <p class="mb-2"><strong>Alamat:</strong> {{ $order->alamat_pengiriman }}</p>
                    @if($order->catatan)
                        <p class="mb-0"><strong>Catatan:</strong> {{ $order->catatan }}</p>
                    @endif
                </div>
            </div>

            <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary w-100">Kembali</a>
        </div>
    </div>
@endsection