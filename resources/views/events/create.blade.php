@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
    <div class="mb-4">
        <h1 class="h3">Add a Pop-up Event</h1>
        <p class="text-muted">Share your next tasting with the community.</p>
    </div>

    <div class="card card-cream coffee-card shadow-sm">
        <div class="card-body coffee-card-body">
            <form action="{{ route('events.store') }}" method="POST" class="row g-3">
                @csrf
                @include('events.form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Publish Event</button>
                    <a href="{{ route('events.index') }}" class="btn btn-link">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
