@extends('layouts.app')

@section('title', 'Create Brew')

@section('content')
    <div class="mb-4">
        <h1 class="h3">Add New Brew</h1>
        <p class="text-muted">List a craft coffee, tea, kombucha, or specialty drink.</p>
    </div>

    <form action="{{ route('brews.store') }}" method="POST" class="card card-cream shadow-sm p-4">
        @csrf
        @include('brews.form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Save Brew</button>
            <a href="{{ route('brews.index') }}" class="btn-cancel">Cancel</a>
        </div>
    </form>
@endsection
