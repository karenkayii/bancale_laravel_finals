@extends('layouts.app')

@section('title', $brew->title)

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-cream shadow-sm">
                @php
                    $coverImage = $brew->image_url ?: 'https://placehold.co/900x600?text=' . urlencode($brew->title);
                @endphp
                <img src="{{ $coverImage }}" class="card-img-top" alt="{{ $brew->title }}" style="height:360px; object-fit:cover;">
                <div class="card-body">
                    <h1 class="h4 mb-2">{{ $brew->title }}</h1>
                    <p class="text-muted small mb-1">{{ $brew->category->name }}</p>
                    <p class="mb-2 text-muted small">Published by {{ $brew->user->name }}</p>
                    <p class="card-text mb-3">{{ $brew->description }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fs-4 fw-semibold">${{ number_format($brew->price, 2) }}</span>
                        <span class="text-muted">Stock: {{ $brew->stock }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('brews.index') }}" class="btn btn-outline-dark">Back to brews</a>
                        <a href="{{ route('brews.edit', $brew) }}" class="btn btn-dark">Edit brew</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-cream shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Place an order</h2>
                    <p class="text-muted">Select a customer and quantity to submit. Sellers manage confirmations in the orders list.</p>
                    @if($customers->isEmpty())
                        <div class="alert alert-warning">You first need customers to place orders. Add them via tinker or seeders.</div>
                    @else
                        <form action="{{ route('brews.orders.store', $brew) }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-12">
                                <label for="user_id" class="form-label">Customer</label>
                                <select name="user_id" id="user_id" class="form-select" required>
                                    <option value="">Select customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} &middot; {{ $customer->email }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" min="1" value="1" class="form-control" id="quantity" name="quantity" required>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-dark w-100" type="submit">Submit order</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
