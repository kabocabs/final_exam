@extends('layouts.app')

@section('title', 'Create Product - Product Catalog')

@section('extra-styles')

@endsection

@section('content')
<div class="form-container">
    <h2> Add New Product</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/products" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Product Name <span style="color: red;">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Price <span style="color: red;">*</span></label>
            <input type="number" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" required>
            @error('price')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="status">Status <span style="color: red;">*</span></label>
            <select id="status" name="status" required>
                <option value="">-- Select Status --</option>
                <option value="Active" @selected(old('status') === 'Active')>Active</option>
                <option value="NotActive" @selected(old('status') === 'NotActive')>Not Active</option>
            </select>
            @error('status')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Product Image</label>
            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
            @error('image')
                <div class="error-message">{{ $message }}</div>
            @enderror
            <img id="imagePreview" class="image-preview" style="display: none;">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">✓ Create Product</button>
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
