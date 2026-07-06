@extends('layouts.app')
@section('title', 'Status Pesanan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-1">Status Pesanan</h4>
                    <p class="text-center text-muted mb-4">
                        #{{ $order->order_code }} — Meja {{ $order->table_number }}
                    </p>

                    {{-- Status Tracker --}}
                    @php
                    $steps = [
                        'waiting_payment' => ['label' => 'Menunggu Bayar',   'icon' => 'bi-clock'],
                        'confirmed'       => ['label' => 'Dikonfirmasi',     'icon' => 'bi-check-circle'],
                        'preparing'       => ['label' => 'Diproses',         'icon' => 'bi-fire'],
                        'ready'           => ['label' => 'Siap Disajikan',   'icon' => 'bi-bell'],
                        'completed'       => ['label' => 'Selesai',          'icon' => 'bi-emoji-smile'],
                    ];
                    $statuses = array_keys($steps);
                    $currentIndex = array_search($order->order_status, $statuses) ?? 0;
                    @endphp

                    <div class="d-flex justify-content-between mb-5 position-relative">
                        <div class="position-absolute top-50 start-0 end-0"
                             style="height:3px; background:#e2e8f0; z-index:0; top:22px!important;"></div>
                        @foreach($steps as $key => $step)
                        @php $idx = array_search($key, $statuses); @endphp
                        <div class="text-center position-relative" style="z-index:1; flex:1">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2
                                {{ $idx <= $currentIndex ? 'bg-danger text-white' : 'bg-light text-muted' }}"
                                 style="width:44px;height:44px;border:3px solid {{ $idx <= $currentIndex ? '#dc3545' : '#e2e8f0' }}">
                                <i class="bi {{ $step['icon'] }}"></i>
                            </div>
                            <div class="small {{ $idx <= $currentIndex ? 'fw-bold text-danger' : 'text-muted' }}">
                                {{ $step['label'] }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Info --}}
                    <div class="bg-light rounded p-3 mb-4 text-center">
                        <h5 class="fw-bold text-danger mb-1">{{ $order->status_label }}</h5>
                        @if($order->order_status === 'preparing')
                        <p class="text-muted small mb-0">Pesananmu sedang dipersiapkan 👨‍🍳</p>
                        @elseif($order->order_status === 'ready')
                        <p class="text-muted small mb-0">Pesananmu siap! Silahkan ambil di kasir 🔔</p>
                        @elseif($order->order_status === 'completed')
                        <p class="text-muted small mb-0">Terima kasih sudah makan di sini! 😊</p>
                        @endif
                    </div>

                    {{-- Item List --}}
                    <h6 class="fw-bold mb-3">Rincian Pesanan:</h6>
                    @foreach($order->items as $item)
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ $item->menu_name }} <small class="text-muted">x{{ $item->quantity }}</small></span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span class="text-danger">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        @if($order->order_status !== 'completed')
                        <a href="{{ route('order.status', $order->order_code) }}"
                           class="btn btn-outline-danger flex-grow-1">
                            <i class="bi bi-arrow-clockwise"></i> Refresh Status
                        </a>
                        @endif
                        <a href="{{ route('home') }}" class="btn btn-danger flex-grow-1">
                            <i class="bi bi-house"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(!in_array($order->order_status, ['completed', 'cancelled']))
<script>
    setTimeout(() => location.reload(), 15000);
</script>
@endif
@endpush