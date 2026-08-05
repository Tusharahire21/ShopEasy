@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">

    <h2>Categories</h2>

    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        Add Category
    </a>

</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered">

    <thead class="table-dark">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Slug</th>
        <th>Status</th>
        <th width="180">Action</th>
    </tr>

    </thead>

    <tbody>

    @forelse($categories as $category)

        <tr>

            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->slug }}</td>
            <td>{{ $category->status ? 'Active' : 'Inactive' }}</td>

            <td>

                <a href="{{ route('categories.edit',$category) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

               <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to delete this category?')">
                    Delete
                </button>
            </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="5" class="text-center">
                No Categories Found
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

@endsection