@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="row">

        <div class="col-md-5">

            @if($product->image)

                <img src="{{ asset('storage/'.$product->image) }}"
                     class="img-fluid rounded shadow">

            @else

                <img src="https://via.placeholder.com/500x400?text=No+Image"
                     class="img-fluid rounded">

            @endif

        </div>

        <div class="col-md-7">

            <h2>{{ $product->name }}</h2>

            <h3 class="text-success mb-3">
                ₹{{ number_format($product->price,2) }}
            </h3>

            <p>
                <strong>Category:</strong>
                {{ $product->category->name }}
            </p>

            <p>
                <strong>Stock:</strong>

                @if($product->stock>0)

                    <span class="badge bg-success">
                        Available
                    </span>

                @else

                    <span class="badge bg-danger">
                        Out of Stock
                    </span>

                @endif

            </p>

            <hr>

            <h5>Description</h5>

            <p>
                {{ $product->description }}
            </p>

            <form action="{{ route('cart.add',$product->id) }}" method="POST">

                @csrf

                <button class="btn btn-success btn-lg">

                    🛒 Add to Cart

                </button>

            </form>

            <a href="{{ route('home') }}"
               class="btn btn-secondary btn-lg">
                Back
            </a>

        </div>

    </div>

</div>

@endsection