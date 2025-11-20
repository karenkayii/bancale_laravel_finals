@extends('layouts.app')

@section('title', 'BrewBazaar | Home')

@section('content')
    <section class="hero-gradient rounded-4 p-5 shadow-lg text-white mb-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-5 fw-semibold">Local brews, carefully crafted at home.</h1>
                <p class="lead">BrewBazaar connects home-brewers with a community of drink lovers. Browse curated coffees, teas, kombucha, and more—then place an order right away.</p>
                <div class="d-flex gap-2">
                    <a class="btn btn-light btn-lg fw-semibold" href="{{ route('brews.index') }}">Browse Brews</a>
                    <a class="btn btn-outline-light btn-lg fw-semibold" href="{{ route('events.index') }}">Upcoming Events</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="card card-cream border-0 shadow-lg">
                    <div class="card-body">
                        <p class="text-muted mb-1">Featured home brews</p>
                        @if($featured->isEmpty())
                            <p class="mb-0">Fresh brews appear once sellers list them. Check back soon!</p>
                        @else
                            <ul class="list-unstyled mb-0">
                                @foreach($featured as $brew)
                                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <div>
                                            <strong>{{ $brew->title }}</strong>
                                            <p class="mb-0 text-muted small">{{ $brew->category->name }}</p>
                                        </div>
                                        <span class="fw-bold">${{ number_format($brew->price, 2) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="fst-italic text-muted mt-2">Published by {{ $featured->first()->user->name }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4">Why BrewBazaar?</h2>
            <a href="{{ route('brews.index') }}" class="text-decoration-none">See the full marketplace →</a>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-cream h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-mug-hot fs-1 text-brown"></i>
                        <h5 class="fw-semibold mt-3">Warm community</h5>
                        <p class="mb-0 text-muted">Connect directly with passionate brewers who love sharing their latest blends.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-cream h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-shop-window fs-1 text-brown"></i>
                        <h5 class="fw-semibold mt-3">Simple commerce</h5>
                        <p class="mb-0 text-muted">Add brews, manage inventory, and process orders with clean forms and Bootstrap cards.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-cream h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-calendar-event fs-1 text-brown"></i>
                        <h5 class="fw-semibold mt-3">Pop-up events</h5>
                        <p class="mb-0 text-muted">Organizers list pop-up markets so fans can plan their next tasting.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="card card-cream p-4 shadow-sm">
            <h3 class="h5 mb-3">Our marketplace in numbers</h3>
            <div class="row text-center">
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Active brews</p>
                    <p class="fs-4 fw-semibold">{{ $featured->count() > 0 ? $featured->count() : 8 }}</p>
                </div>
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Categories</p>
                    <p class="fs-4 fw-semibold">5+</p>
                </div>
                <div class="col-md-4">
                    <p class="mb-1 text-muted">Events this month</p>
                    <p class="fs-4 fw-semibold">3</p>
                </div>
            </div>
        </div>
    </section>
@endsection
