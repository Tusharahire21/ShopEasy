@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Products</h2>

        <a href="{{ route('products.create') }}" class="btn btn-primary">
            Add Product
        </a>
    </div>

    <form action="{{ route('products.index') }}" method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Search Product">
            </div>

            <div class="col-md-2">
                <button class="btn btn-success">
                    Search
                </button>
            </div>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-hover">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Category</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($products as $product)

            <tr>

                <td>{{ $product->id }}</td>

                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             width="60"
                             height="60"
                             class="rounded"
                             style="object-fit:cover;">
                    @else
                        No Image
                    @endif
                </td>

                <td>{{ $product->category->name }}</td>

                <td>{{ $product->name }}</td>

                <td>₹ {{ number_format($product->price,2) }}</td>

                <td>{{ $product->stock }}</td>

                <td>
                    @if($product->status)
                        <span class="badge bg-success">
                            Active
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Inactive
                        </span>
                    @endif
                </td>

                <td>

                    <a href="{{ route('products.edit',$product->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy',$product->id) }}"
                          method="POST"
                          class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this product?')">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8" class="text-center">
                    No Products Found
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

    <div class="d-flex justify-content-center">
        {{ $products->links() }}
    </div>

</div>

@endsection