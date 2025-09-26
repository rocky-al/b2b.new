@extends('admin.layouts.app')
@section('content')
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth">
                <div class="row flex-grow">
                    <div class="col-lg-6 mx-auto">
                        <div class="auth-form-light text-left p-5">
                            <div class="brand-logo">
                                <div class="col-md-12 text-center">
                                    <img src="{{ assets_url('images', 'logo.png') }}" alt="logo" /><br>
                                </div>
                            </div>
                            <h4>New Password </h4>
                            <div class="col-md-12">
                                <center>@include('admin.includes.alert')</center>
                            </div>
                            <form class="pt-3" method="POST"
                                action="{{ route('admin.login.confirm-password', ['token' => $token]) }}"
                                id="confirm_password_form">
                                @csrf
                                <div class="form-group">
                                    <label for="">Password</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                        value="{{ old('password') }}">
                                    @error('password')
                                        <div class="help-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="">Confirm Password</label>
                                    <input type="password" name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                        placeholder="Confirm Password">
                                    @error('password_confirmation')
                                        <div class="help-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mt-3 text-center">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        Reset Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
@endsection

@section('scripts')
    <script>
        setTimeout('$("#errorBlock").fadeOut();', 5000);
        setTimeout('$(".alert-danger").fadeOut();', 5000);
    </script>
    <script>
        $('#confirm_password_form').bootstrapValidator({
            excluded: ':disabled, :hidden',
            framework: 'bootstrap',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                password: {
                    validators: {
                        notEmpty: {
                            message: "The Password field is required"
                        }
                    }
                },
                password_confirmation: {
                    validators: {
                        notEmpty: {
                            message: "The Confirm password field is required"
                        },
                        identical: {
                            field: 'password',
                            message: "The Confirm password must be same as password"
                        }
                    }
                }
            }
        })
    </script>
@endsection
