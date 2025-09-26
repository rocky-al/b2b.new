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
                            <h4>Hello! let's get started</h4>
                            <div class="col-md-12">
                                <center>@include('admin.includes.alert')</center>
                            </div>
                            <h6 class="font-weight-light">
                                An OTP has been sent to your email address. Please check your inbox and follow the
                                instructions to proceed.
                            </h6>
                            <form class="pt-3" method="POST"
                                action="{{ route('admin.verify-otp', ['token' => $token, 'otp_type' => 'forgot_password']) }}"
                                id="verify_otp_form">
                                @csrf
                                <div class="form-group">
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                    <input type="hidden" name="otp_type" value="{{ $otp_type }}">
                                    <input type="number" name="otp"
                                        class="form-control @error('otp') is-invalid @enderror"
                                        placeholder="OTP"
                                        value="{{ old('otp') }}">
                                    @error('otp')
                                        <div class="help-block">{{ $message }}</div>
                                    @enderror
                                    <div id="timer">
                                    </div>
                                    <div id="resend_otp">
                                        <a
                                            href="{{ route('admin.resend-otp', ['token' => $token, 'otp_type' => 'forgot_password']) }}">Resend
                                            Otp</a>
                                    </div>
                                </div>
                                <div class="mt-3 text-center">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        Verify Otp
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
        $('#verify_otp_form').bootstrapValidator({
            excluded: ':disabled, :hidden',
            framework: 'bootstrap',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                otp: {
                    validators: {
                        notEmpty: {
                            message: "The OTP field is required"
                        }
                    }
                }
            }
        })
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Timer countdown in seconds
            let countdown = 60;

            // Timer and Resend OTP elements
            const timerElement = document.getElementById("timer");
            const resendOtpElement = document.getElementById("resend_otp");

            // Initially hide the Resend OTP link
            resendOtpElement.style.display = "none";

            // Start the countdown timer
            const timerInterval = setInterval(function() {
                if (countdown > 0) {
                    // Display the remaining time
                    timerElement.innerHTML = "You can resend OTP in" +
                        ` ${countdown} ` + "seconds";
                    countdown--;
                } else {
                    // Stop the timer
                    clearInterval(timerInterval);

                    // Hide the timer and show the Resend OTP link
                    timerElement.innerHTML = "";
                    resendOtpElement.style.display = "block";
                }
            }, 1000); // Update every second
        });
    </script>
@endsection
