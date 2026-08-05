@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add Product</h2>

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

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">        @csrf

        <div class="mb-3">
            <label class="form-label">Category</label>

            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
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
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>

            <input
                type="number"
                step="0.01"
                name="price"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>

            <input
                type="number"
                name="stock"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>

            <textarea
                name="description"
                class="form-control"
                rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Product Image</label>

            <input type="file"
                name="image"
                class="form-control">
        </div>

        <div class="form-check mb-4">
            <input
                class="form-check-input"
                type="checkbox"
                name="status"
                id="status"
                checked>

            <label class="form-check-label" for="status">
                Active
            </label>
        </div>

        <button class="btn btn-success">
            Save Product
        </button>

    </form>

</div>

@endsection