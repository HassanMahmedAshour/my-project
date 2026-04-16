@extends('layouts.header')

@section('title')
    Create Product
@endsection

@section('content')
    @include('layouts.nav')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0 rounded-4">

                    <!-- Card Header -->
                    <div class="card-header bg-primary text-white text-center rounded-top">
                        <h4 class="mb-0">Add New Product</h4>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('add') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter product name"
                                    required>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea class="form-control" rows="3" name="description" placeholder="Enter description" required></textarea>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Price</label>
                                <input type="number" step="0.01" class="form-control" name="price"
                                    placeholder="Enter price" required>
                            </div>

                            <div class="row">

                                <!-- Category -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Category</label>
                                    <select class="form-control" name="category_id">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Brand -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Brand</label>
                                    <select class="form-control" name="brand_id">
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <!-- Stock -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Stock</label>
                                <input type="number" class="form-control" name="stock" placeholder="Enter stock"
                                    required>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg rounded-3">
                                    Save Product
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
