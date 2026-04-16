@extends("layouts.header")

@section('title') Edit @endsection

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
                    <form method="POST" action="{{ route('update' , $product->id ) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter product name" required value="{{old('name' , $product->name)}}">
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea class="form-control" rows="3" name="description" placeholder="Enter description" required value="{{old('description' , $product->description)}}"></textarea>
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Price</label>
                            <input type="number" step="0.01" class="form-control" name="price" placeholder="Enter price" required value="{{old('price' , $product->price)}}">
                        </div>

                        <!-- Category ID -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category ID</label>
                            <select name="category_id" class="form-control" required>
                            @foreach ($categories as $cat )
                             <option value="{{$cat->id}}"
                                {{$cat->id== $product->category_id ? "selected" : '' }}>
                                {{$cat->name}}
                             </option>
                           @endforeach
                           </select>
                        </div>

                        <!-- Brand ID -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Brand ID</label>
                            <select name="brand_id" class="form-control" required>
                            @foreach ($brands as $brand )
                              <option value="{{$brand->id}}"
                                {{$brand->id== $product->brand_id ? "selected" : '' }}>
                                {{$brand->name}}
                              </option>
                           @endforeach
                            </select>
                        </div>

                        <!-- Stock -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Stock</label>
                            <input type="number" class="form-control" name="stock" placeholder="Enter stock" required value="{{old('stock' , $product->stock)}}">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg rounded-3">
                                Update
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
