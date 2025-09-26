@extends('admin.layouts.app')

@section('content')
    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="page-title">
                                <i class="fa fa-users" aria-hidden="true"></i> Change Admin Password
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12 text-center">
                                @include('admin.includes.alert')
                            </div>
                            <form class="pt-3" method="POST" action="{{ route('admin.update-password') }}"
                                enctype="multipart/form-data" name="chnage_password" id="chnage_password">
                                @csrf

                                <div class="form-group">
                                    <label for="current_password">Current Password <span class="required_field">*</span></label>
                                    <input type="password" name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        id="current_password" placeholder="Enter Current Password"
                                        value="{{ old('current_password', request()->input('current_password')) }}">
                                    @error('current_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">New Password <span class="required_field">*</span></label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror" id="password"
                                        placeholder="Enter New Password"
                                        value="{{ old('password', request()->input('password')) }}">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Confirm Password <span class="required_field">*</span></label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                        id="password_confirmation" placeholder="Enter Confirm Password"
                                        value="{{ old('password_confirmation', request()->input('password_confirmation')) }}">
                                    @error('password_confirmation')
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

@section('scripts')
    <script>
        var table = '';
        $(document).ready(function() {
            // Initialize BootstrapValidator
            let form = $('#chnage_password').bootstrapValidator({
                excluded: ':disabled, :hidden',
                framework: 'bootstrap',
                fields: {
                    current_password: {
                        validators: {
                            notEmpty: {
                                message: "The Current Password is required and cannot be empty"
                            }
                        }
                    },
                    password: {
                        validators: {
                            notEmpty: {
                                message: "The Password is required and cannot be empty"
                            }
                        }
                    },
                    password_confirmation: {
                        validators: {
                            notEmpty: {
                                message: "The Confirm Password is required and cannot be empty"
                            },
                            identical: {
                                field: 'password',
                                message: "The password and its confirm are not the same"
                            }
                        }
                    }
                }
            });
        });
    </script>
@stop
