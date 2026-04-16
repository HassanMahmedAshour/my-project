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
                    <h4 class="mb-0">Add Users</h4>
                </div>

                <!-- Card Body -->
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('updateadmin' , $user->id ) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter product name" required value="{{old('name' , $user->name)}}">
                        </div>

                        <!-- email -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Name</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter email" required value="{{old('email' , $user->email )}}">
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
