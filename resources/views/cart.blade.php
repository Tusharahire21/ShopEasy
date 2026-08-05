@extends('layouts.app')

@section('content')

<div class="container mt-5">

<h2 class="mb-4">Shopping Cart</h2>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

@if(count($cart)>0)

<table class="table table-bordered">

<thead>

<tr>

<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@php $grand=0; @endphp

@foreach($cart as $id=>$item)

@php
$total=$item['price']*$item['quantity'];
$grand+=$total;
@endphp

<tr>

<td>

@if($item['image'])

<img src="{{ asset('storage/'.$item['image']) }}"
width="70">

@endif

</td>

<td>{{ $item['name'] }}</td>

<td>₹{{ $item['price'] }}</td>

<td>{{ $item['quantity'] }}</td>

<td>₹{{ $total }}</td>

<td>

<a href="{{ route('cart.remove',$id) }}"
class="btn btn-danger btn-sm">

Remove

</a>

</td>

</tr>

@endforeach

<tr>

<th colspan="4" class="text-end">

Grand Total

</th>

<th>

₹{{ $grand }}

</th>

<th></th>

</tr>

</tbody>

</table>

@else

<div class="alert alert-warning">

Cart is Empty

</div>

@endif

</div>

@endsection