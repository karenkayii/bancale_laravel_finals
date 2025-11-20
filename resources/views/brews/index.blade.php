@extends('layouts.app')

@section('title', 'Browse Brews')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1">Browse Brews</h1>
            <p class="text-muted mb-0">Curated coffees, teas, kombuchas, and more from local sellers.</p>
        </div>
        <a href="{{ route('brews.create') }}" class="btn btn-outline-dark align-self-start">Add New Brew</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <form class="input-group" method="GET" action="{{ route('brews.index') }}">
                <span class="input-group-text">Category</span>
                <select class="form-select" name="category" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @foreach($brews as $brew)
            @php
                $coverImage = $brew->image_url ?: 'https://placehold.co/600x400?text=' . urlencode($brew->title);
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card card-cream coffee-card h-100 shadow-sm">
                    <img src="{{ $coverImage }}" class="card-img-top" alt="{{ $brew->title }}" style="height:200px; object-fit:cover;" loading="lazy">
                    <div class="card-body d-flex flex-column coffee-card-body">
                        <h5 class="card-title">{{ $brew->title }}</h5>
                        <p class="text-muted mb-1 small">{{ $brew->category->name }}</p>
                        <p class="card-text text-truncate">{{ $brew->description }}</p>
                        <p class="fw-semibold fs-5 mt-auto">${{ number_format($brew->price, 2) }}</p>
                        <p class="mb-1 text-muted small">Stock: {{ $brew->stock }}</p>
                        <div class="d-flex gap-2 mt-2">
                            <a href="{{ route('brews.show', $brew) }}" class="btn btn-sm btn-outline-dark flex-fill">View</a>
                            <a href="{{ route('brews.edit', $brew) }}" class="btn btn-sm btn-dark flex-fill">Edit</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
