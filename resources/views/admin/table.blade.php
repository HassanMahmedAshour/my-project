@extends('layouts.header')

@section('title') Products @endsection

@section('content')

{{-- nav --}}
@include('layouts.nav')
{{-- endnav --}}

<div class="container-fluid mt-4">
    <div class="row">

        {{-- sidebar --}}
        <div class="col-md-3 col-lg-2">
            @include('layouts.side')
        </div>

        {{-- content --}}
        <div class="col-md-9 col-lg-10">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Products</h2>
            </div>

            <!-- Card -->
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center mb-0">

                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Brand</th>
                                    <th>Description</th>
                                    <th width="200">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($allproducts as $product)
                                <tr>
                                    <td>{{$product->id}}</td>
                                    <td class="fw-semibold">{{$product->name}}</td>
                                    <td>${{$product->price}}</td>
                                    <td>{{$product->category->name}}</td>
                                    <td>{{$product->brand->name}}</td>
                                    <td>{{ Str::limit($product->description, 50) }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{route('edit', $product->id)}}"
                                               class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{route('delete', $product->id)}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-muted py-4">
                                        No products found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
                <a href="{{route('create')}}" class="btn btn-success">
                    + Create Product
                </a>
        </div>
    </div>
</div>

@endsection
