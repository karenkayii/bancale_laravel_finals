@php
    $event ??= null;
@endphp
<div class="mb-3">
    <label class="form-label" for="title">Event Title</label>
    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $event?->title) }}" required>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="location">Location</label>
        <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $event?->location) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="date">Date</label>
        <input type="date" id="date" name="date" class="form-control" value="{{ old('date', optional($event)->date?->format('Y-m-d')) }}" required>
    </div>
</div>
<div class="mt-3 mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $event?->description) }}</textarea>
</div>
