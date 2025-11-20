@php
    $brew ??= null;
@endphp
<div class="mb-3">
    <label class="form-label" for="title">Title</label>
    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $brew?->title) }}" required>
</div>
<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $brew?->description) }}</textarea>
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label" for="price">Price (USD)</label>
        <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" value="{{ old('price', $brew?->price) }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="stock">Stock</label>
        <input type="number" min="0" class="form-control" id="stock" name="stock" value="{{ old('stock', $brew?->stock) }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="image_url">Image URL</label>
        <input type="url" class="form-control" id="image_url" name="image_url" value="{{ old('image_url', $brew?->image_url) }}">
    </div>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="category_id">Category</label>
        <select class="form-select" id="category_id" name="category_id" required>
            <option value="">Select category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $brew?->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="user_id">Seller</label>
        <select class="form-select" id="user_id" name="user_id" required>
            <option value="">Choose seller</option>
            @foreach($sellers as $seller)
                <option value="{{ $seller->id }}" {{ old('user_id', $brew?->user_id) == $seller->id ? 'selected' : '' }}>
                    {{ $seller->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" value="1" id="featured" name="featured" {{ old('featured', $brew?->featured) ? 'checked' : '' }}>
    <label class="form-check-label" for="featured">Mark as featured</label>
</div>
