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
                            <h4>Reset Password</h4>
                            <div class="col-md-12">
                                <center>@include('admin.includes.alert')</center>
                            </div>
                            <h6 class="font-weight-light">
                                Enter the email associated with your account and we'll send on email with instructions to
                                reset your password
                            </h6>
                            <form class="pt-3" method="POST" action="{{ route('admin.forgot_password') }}"
                                id="forgot_password_form">
                                @csrf
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="hidden" name="type" value="send_email">
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror" placeholder="Email"
                                        value="{{ old('email', request()->input('email')) }}">
                                    @error('email')
                                        <div class="help-block">{{ $message }}</div>
                                    @enderror
                                    <div id="timer">
                                    </div>
                                </div>
                                <div class="mt-3 text-center">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        Send
                                    </button>
                                </div>
                                <div class="text-center mt-4 font-weight-light"><a href="{{ route('admin.login') }}"
                                        class="text-primary"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back To Login</a>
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
        $('#forgot_password_form').bootstrapValidator({
            excluded: ':disabled, :hidden',
            framework: 'bootstrap',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                email: {
                    validators: {
                        notEmpty: {
                            message: "The Email field is required."
                        }
                    }
                }
            }
        })
    </script>
@endsection
