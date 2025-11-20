@extends('layouts.app')

@section('title', 'Edit Brew')

@section('content')
    <div class="mb-4">
        <h1 class="h3">Update Brew</h1>
        <p class="text-muted">Make adjustments before the next pop-up release.</p>
    </div>

    <form action="{{ route('brews.update', $brew) }}" method="POST" class="card card-cream shadow-sm p-4">
        @csrf
        @method('PUT')
        @include('brews.form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Update Brew</button>
            <a href="{{ route('brews.index') }}" class="btn btn-link">Cancel</a>
        </div>
    </form>
@endsection
