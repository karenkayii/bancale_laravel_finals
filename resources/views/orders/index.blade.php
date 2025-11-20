@extends('layouts.app')

@section('title', 'Orders')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Customer Orders</h1>
            <p class="text-muted mb-0">Track every brew purchase with status badges, totals, and quick updates.</p>
        </div>
        <a href="{{ route('brews.index') }}" class="btn btn-outline-light border text-dark">
            <i class="bi bi-cup-hot me-1"></i> Browse Brews
        </a>
    </div>

    <div class="row g-4">
        @forelse($orders as $order)
            <div class="col-md-6">
                <div class="card coffee-card shadow-sm h-100">
                    <div class="card-body coffee-card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="card-title mb-1">{{ $order->brew->title }}</h5>
                                <p class="mb-1 text-muted small"><i class="bi bi-tags"></i> {{ $order->brew->category->name }}</p>
                            </div>
                            <span class="badge badge-status text-bg-{{ match($order->status) {
                                'pending' => 'warning',
                                'confirmed' => 'success',
                                'cancelled' => 'danger',
                            } }} fw-semibold px-3 py-2">{{ ucfirst($order->status) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <p class="mb-0 text-muted small"><i class="bi bi-person-badge"></i> {{ $order->user->name }}</p>
                            <p class="mb-0 text-muted small"><i class="bi bi-calendar3"></i> {{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <p class="mb-0 text-muted small"><i class="bi bi-basket3"></i> Qty: {{ $order->quantity }}</p>
                            <p class="mb-0 text-dark fw-semibold">Total ${{ number_format($order->total, 2) }}</p>
                        </div>
                        <form action="{{ route('orders.update-status', $order) }}" method="POST" class="mt-auto">
                            @csrf
                            @method('PATCH')
                            <div class="row g-2 align-items-center">
                                <div class="col-auto">
                                    <label class="visually-hidden" for="status-{{ $order->id }}">Status</label>
                                    <select class="form-select form-select-sm" id="status-{{ $order->id }}" name="status">
                                        @foreach(['pending', 'confirmed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col">
                                    <button class="btn btn-sm btn-dark w-100" type="submit">
                                        <i class="bi bi-arrow-repeat"></i> Update status
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center">No orders yet. Place one from the marketplace.</div>
            </div>
        @endforelse
    </div>

@endsection
