@extends('userPanel.layouts.app')
@section('content')
    <div class="container-fluid">
        <canvas class="particles"></canvas>

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0">Raise Complaint</h4>
                </div>
            </div>
        </div>

        {{-- form --}}
        <div class="card">
            <div class="card-body">
                <div class="comment_form">
                    <h4 class="mb-0 fw-bold">
                        Complaint Registration Options
                    </h4>
                    <form method="post" action="#">
                        @csrf
                        <hr>
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <input type="radio" value="mobile_number" name="option" class="option" checked>
                                <b>Mobile No + Date Range</b>
                                <input type="radio" value="transaction_id" name="option" class="option ms-3">
                                <b>B-connect Transaction ID</b>
                            </div>

                            <div class="col-12">
                                {{-- Mobile + Date Range --}}
                                <div id="mobile_number_div">
                                    <div class="row">
                                        <div class="form-group col-lg-6 mb-3">
                                            <label class="form-label">Mobile Number <sup>*</sup></label>
                                            <input id="input_phone" class="form-control" type="tel" name="phone"
                                                placeholder="+91 0123456789" required>
                                        </div>
                                        <div class="form-group col-lg-6 mb-3">
                                            <label class="form-label">Date Range <sup>*</sup></label>
                                            <input class="form-control" placeholder="Date Range" type="text"
                                                name="from_date" id="range-datepicker" readonly required>
                                        </div>
                                    </div>
                                </div>

                                {{-- B-Connect Transaction ID --}}
                                <div id="b_connect_div" class="mb-3" style="display: none;">
                                    <div class="form-group">
                                        <label class="form-label">B-connect Transaction ID <sup>*</sup></label>
                                        <input id="transaction_id" class="form-control" type="text" name="transaction_id"
                                            placeholder="Enter Transaction Reference ID">
                                    </div>
                                </div>

                                <h5 class="fw-bold">Complaint Details</h5>
                                <hr>
                                <div class="form-group mb-3">
                                    <label class="form-label">Type of Complaint <sup>*</sup></label>
                                    <select name="type_of_complaint" id="type_of_complaint" class="form-control form-select"
                                        required>
                                        <option value="">--Select--</option>
                                        <option value="transaction">Transaction</option>
                                        <option value="service">Service</option>
                                        <option value="technical">Technical</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Complaint Disposition <sup>*</sup></label>
                                    <select id="complaintDisposition" name="complaint_disposition"
                                        class="form-control form-select" required>
                                        <option value="">Select Complaint Disposition</option>
                                        <option value="amount_debited_service_not_received">
                                            Transaction Successful, Amount Debited but services not received
                                        </option>
                                        <option value="amount_debited_service_disconnected">
                                            Transaction Successful, Amount Debited but Service Disconnected or Service
                                            Stopped
                                        </option>
                                        <option value="amount_debited_late_payment_surcharge">
                                            Transaction Successful, Amount Debited but Late Payment Surcharge Charges add in
                                            next bill
                                        </option>
                                        <option value="erroneously_paid_wrong_account">
                                            Erroneously paid in wrong account
                                        </option>
                                        <option value="duplicate_payment">
                                            Duplicate Payment
                                        </option>
                                        <option value="erroneously_paid_wrong_amount">
                                            Erroneously paid the wrong amount
                                        </option>
                                        <option value="payment_info_not_received">
                                            Payment information not received from Biller or Delay in receiving payment info
                                        </option>
                                        <option value="bill_paid_amount_not_adjusted">
                                            Bill Paid but Amount not adjusted or still showing due amount
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label class="form-label">Complaint Description <sup>*</sup></label>
                                    <textarea name="complaint_description" class="form-control" id="complaint_description"
                                        placeholder="Please provide detailed description of your complaint..." required></textarea>
                                </div>

                                <button class="btn btn-primary mt-3" type="submit">
                                    Submit Complaint
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const options = document.querySelectorAll(".option");
            const mobileDiv = document.getElementById("mobile_number_div");
            const bConnectDiv = document.getElementById("b_connect_div");

            options.forEach(option => {
                option.addEventListener("change", function() {
                    if (this.value === "mobile_number") {
                        mobileDiv.style.display = "block";
                        bConnectDiv.style.display = "none";
                    } else if (this.value === "transaction_id") {
                        mobileDiv.style.display = "none";
                        bConnectDiv.style.display = "block";
                    }
                });
            });
        });
    </script>
    <script>
        document.getElementById("range-datepicker").flatpickr({
            mode: "range"
        })
    </script>
@endsection
