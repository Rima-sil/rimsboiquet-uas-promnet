@extends('user.layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Pesanan Saya</h2>
    </div>

    @if(count($orders) > 0)
        @foreach($orders as $order)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <h6 class="mb-1">{{ $order->nomor_pesanan }}</h6>
                            <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                        </div>
                        <div class="col-md-2">
                            <span
                                class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'selesai' ? 'success' : 'primary') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="col-md-3">
                            <p class="mb-0 fw-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted">{{ $order->orderItems->count() }} item</small>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-custom">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{ $orders->links() }}
    @else
        <div class="text-center py-5">
            <h4 class="text-muted">Belum ada pesanan</h4>
            <a href="{{ route('user.dashboard') }}" class="btn btn-custom mt-3">Mulai Belanja</a>
        </div>
    @endif
@endsection