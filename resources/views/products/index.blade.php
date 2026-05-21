@extends('layouts.app')

@section('title', 'Products - Product Catalog')

@section('extra-styles')

@endsection

@section('content')
<div class="products-header">
    <h2>Product Catalog</h2>
    <a href="/products/create" class="btn btn-success">+ Add New Product</a>
</div>

<form method="GET" action="/products" class="search-bar">
    <input type="text" name="search" placeholder="Search by product name or description..." value="{{ $search }}">
    <button type="submit" class="btn btn-primary">Search</button>
    @if($search)
        <a href="/products" class="btn btn-secondary">Clear</a>
    @endif
</form>

@if($products->count() > 0)
    <div class="products-grid">
        @foreach($products as $product)
        <div class="product-card">
            <div class="product-image">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <div>
                        <div"></div>
                        <p>No Image</p>
                    </div>
                @endif
            </div>
            <div class="product-body">
                <div class="product-name">{{ $product->name }}</div>
                @if($product->description)
                    <p class="product-description">{{ $product->description }}</p>
                @endif
                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                <span class="product-status @if($product->status === 'Active') status-active @else status-notactive @endif">
                    {{ $product->status }}
                </span>
                <div class="product-actions">
                    <a href="/products/{{ $product->id }}/edit" class="btn btn-warning">Edit</a>
                    <form method="POST" action="/products/{{ $product->id }}" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination">
        @if ($products->onFirstPage())
            <span class="disabled">« Previous</span>
        @else
            <a href="{{ $products->previousPageUrl() }}">« Previous</a>
        @endif

        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
            @if ($page == $products->currentPage())
                <span class="active">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($products->hasMorePages())
            <a href="{{ $products->nextPageUrl() }}">Next »</a>
        @else
            <span class="disabled">Next »</span>
        @endif
    </div>
@else
    <div class="no-products">
        <h3>📭 No Products Found</h3>
        <p>
            @if($search)
                No products match your search. <a href="/products">View all products</a>
            @else
                No products available. <a href="/products/create">Create the first product</a>
            @endif
        </p>
    </div>
@endif
@endsection
