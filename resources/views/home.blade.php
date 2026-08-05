@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">🛒 ShopEasy</h1>
        <p class="text-muted">
            Welcome to ShopEasy - Find the Best Products at Affordable Prices
        </p>
    </div>

    <div class="row">

        @forelse($products as $product)

            <div class="col-md-3 mb-4">

                <div class="card h-100 shadow-sm">

                    @if($product->image)

                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="card-img-top"
                             style="height:220px;object-fit:cover;">

                    @else

                        <img src="https://via.placeholder.com/300x220?text=No+Image"
                             class="card-img-top">

                    @endif

                    <div class="card-body">

                        <h5>{{ $product->name }}</h5>

                        <p class="text-muted">
                            {{ $product->category->name }}
                        </p>

                        <h4 class="text-success">
                            ₹{{ number_format($product->price,2) }}
                        </h4>

                        <p>

                            @if($product->stock>0)

                                <span class="badge bg-success">
                                    In Stock
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Out of Stock
                                </span>

                            @endif

                        </p>

                    </div>

                    <div class="card-footer bg-white">

                        <a href="{{ route('product.show',$product->id) }}"
                           class="btn btn-primary w-100">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning text-center">
                    No Products Available
                </div>

            </div>

        @endforelse

    </div>

    <div class="d-flex justify-content-center mt-4">

        {{ $products->links() }}

    </div>

</div>

@endsection