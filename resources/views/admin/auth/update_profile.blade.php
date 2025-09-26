@extends('admin.layouts.app')

@section('content')
    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="page-title">
                                <i class="fa fa-users" aria-hidden="true"></i> Update Profile
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12 text-center">
                                @include('admin.includes.alert')
                            </div>
                            <form class="pt-3" method="POST" action="{{ route('admin.profile') }}"
                                enctype="multipart/form-data" name="profile" id="profile">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Name <span class="required_field">*</span></label>
                                    <input type="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Enter Name" value="{{ old('name', $user['name']) }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone_number">Phone Number <span class="required_field">*</span></label>
                                    <input type="phone_number" name="phone_number"
                                        class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
                                        placeholder="Enter Phone Number"
                                        value="{{ old('phone_number', $user['phone_number']) }}">
                                    @error('phone_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>
@endsection
