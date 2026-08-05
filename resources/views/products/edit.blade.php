@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Product</h2>

        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Category</label>

            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Name</label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $product->name) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control"
                value="{{ old('price', $product->price) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>

            <input
                type="number"
                name="stock"
                class="form-control"
                value="{{ old('stock', $product->stock) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>

            <textarea
                name="description"
                class="form-control"
                rows="4">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Product Image</label>

            <input type="file" name="image" class="form-control">

            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                    width="120"
                    class="mt-2 rounded border">
            @endif
        </div>

        <div class="form-check mb-4">
            <input
                class="form-check-input"
                type="checkbox"
                name="status"
                id="status"
                {{ $product->status ? 'checked' : '' }}>

            <label class="form-check-label" for="status">
                Active
            </label>
        </div>

        <button class="btn btn-success">
            Update Product
        </button>

    </form>

</div>

@endsection