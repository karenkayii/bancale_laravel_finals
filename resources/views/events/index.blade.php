@extends('layouts.app')

@section('title', 'Pop-up Events')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pop-up Events</h1>
            <p class="text-muted mb-0">Share or find the next tasting experience with curated pop-ups.</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-outline-light border text-dark">
            <i class="bi bi-calendar-plus"></i> New Event
        </a>
    </div>

    <div class="row g-4">
        @forelse($events as $event)
            <div class="col-md-6">
                <div class="card coffee-card shadow-sm h-100">
                    <div class="card-body coffee-card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="card-title mb-1">{{ $event->title }}</h5>
                                <p class="mb-0 text-muted small"><i class="bi bi-geo-alt"></i> {{ $event->location }}</p>
                            </div>
                            <span class="badge bg-dark text-white px-3 py-2">{{ $event->date->format('M d') }}</span>
                        </div>
                        <p class="card-text mb-4">{{ $event->description }}</p>
                        <div class="mt-auto">
                            <div class="d-flex gap-2">
                                <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-outline-dark flex-fill">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('events.destroy', $event) }}" method="POST" class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center mb-0">No events yet. Add one to invite your community.</div>
            </div>
        @endforelse
    </div>
@endsection
