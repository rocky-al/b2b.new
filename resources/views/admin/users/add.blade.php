@extends('admin.layouts.app')

@section('content')
    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-10 m_auto">
                                    <h3 class="page-title">
                                        <i class="fa fa-users" aria-hidden="true"></i> Add User / Sub Admin
                                    </h3>
                                </div>
                                <!-- <div class="col-md-2"> -->
                                <div class="col-12 col-md-2 d-flex justify-content-start justify-content-md-end">
                                    <a href="{{ route('admin.user.search') }}" class="btn btn-primary"
                                        style="">Back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12">
                                <center>@include('admin.includes.alert')</center>
                            </div>
                            <form class="" method="POST" action="{{ route('admin.user.store') }}"
                                enctype="multipart/form-data" id="add_user" name="add_user">
                                @csrf

                                <div class="form-group">
                                    <label for="user_type">User Role <span class="required_field">*</span></label>
                                    <select name="user_type" class="select2 form-control">
                                        <option value="">--Select Option--</option>
                                        <option value="{{ USER }}">User</option>
                                        <option value="{{ SUB_ADMIN }}">Sub Admin</option>
                                    </select>
                                    @error('user_type')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="name">Name <span class="required_field">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Enter Name" value="{{ old('name', request()->input('name')) }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">Email <span class="required_field">*</span></label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror" id="email"
                                        placeholder="Enter Email" value="{{ old('email', request()->input('email')) }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone_number">Phone Number <span class="required_field">*</span></label>
                                    <input type="number" name="phone_number"
                                        class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
                                        placeholder="Enter Phone Number"
                                        value="{{ old('phone_number', request()->input('phone_number')) }}">
                                    @error('phone_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">Password <span class="required_field">*</span></label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror" id="password"
                                        placeholder="Enter Password"
                                        value="{{ old('password', request()->input('password')) }}">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Confirm Password <span
                                            class="required_field">*</span></label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                        id="password_confirmation" placeholder="Enter Confirm Password"
                                        value="{{ old('password_confirmation', request()->input('password_confirmation')) }}">
                                    @error('password_confirmation')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                <a href="{{ route('admin.user.search') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>
@endsection
