@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
    <div class="mb-4">
        <h1 class="h3">Update Event</h1>
        <p class="text-muted">Refine the details before the next pop-up.</p>
    </div>

    <div class="card card-cream coffee-card shadow-sm">
        <div class="card-body coffee-card-body">
            <form action="{{ route('events.update', $event) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                @include('events.form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark">Save Changes</button>
                    <a href="{{ route('events.index') }}" class="btn btn-link">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
