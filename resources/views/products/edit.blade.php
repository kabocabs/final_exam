@extends('layouts.app')

@section('title', 'Edit Product - Product Catalog')

@section('extra-styles')

@endsection

@section('content')
<div class="form-container">
    <h2> Edit Product</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/products/{{ $product->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Product Name <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Price <span style="color: red;">*</span></label>
            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
            @error('price')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status <span style="color: red;">*</span></label>
            <select id="status" name="status" required>
                <option value="">-- Select Status --</option>
                <option value="Active" @selected(old('status', $product->status) === 'Active')>Active</option>
                <option value="NotActive" @selected(old('status', $product->status) === 'NotActive')>Not Active</option>
            </select>
            @error('status')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        @if($product->image)
        <div class="form-group current-image">
            <label>Current Image</label>
            <div style="border: 1px solid #ddd; padding: 1rem; border-radius: 4px;">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="image-preview">
            </div>
        </div>
        @endif

        <div class="form-group">
            <label for="image">Update Product Image </label>
            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
            @error('image')
                <div class="error-message">{{ $message }}</div>
            @enderror
            <img id="imagePreview" class="image-preview" style="display: none;">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">✓ Update Product</button>
            <a href="/products" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection
