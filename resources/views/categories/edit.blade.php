@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>Edit Product</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Category</label>

            <select name="category_id" class="form-select" required>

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

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $product->name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>

            <input type="number"
                   step="0.01"
                   name="price"
                   class="form-control"
                   value="{{ old('price', $product->price) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>

            <input type="number"
                   name="stock"
                   class="form-control"
                   value="{{ old('stock', $product->stock) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>

            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-check mb-3">

            <input type="checkbox"
                   class="form-check-input"
                   name="status"
                   id="status"
                   {{ $product->status ? 'checked' : '' }}>

            <label class="form-check-label">
                Active
            </label>

        </div>

        <button class="btn btn-success">
            Update Product
        </button>

        <a href="{{ route('products.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

@endsection