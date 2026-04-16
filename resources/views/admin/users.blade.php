@extends('layouts.header')

@section('title') Users @endsection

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
                <h2 class="fw-bold">Users</h2>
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
                                    <th>Email</th>
                                    <th width="200">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($alluser as $user)
                                <tr>
                                    <td>{{$user->id}}</td>
                                    <td class="fw-semibold">{{$user->name}}</td>
                                    <td class="text-muted">{{$user->email}}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{route('editadmin' , $user->id)}}"
                                               class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>

                                            <form method="POST" action="{{route('deleteadmin', $user->id)}}">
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
                                    <td colspan="4" class="text-muted py-4">
                                        No users found
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
            <a href="{{route('createadmin')}}" class="btn btn-success">
                + Create User
            </a>
        </div>
    </div>
</div>

@endsection
