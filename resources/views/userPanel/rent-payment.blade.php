@extends('userPanel.layouts.app')
@section('content')
    <div class="container-fluid">
        <canvas class="particles"></canvas>

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0">Rent Payment</h4>
                </div>
            </div>
        </div>

        {{-- form --}}
        <div class="card">
            <div class="card-body">
                <div class="comment_form">
                    <h4 class="mb-0 fw-bold">
                        Rent Payment
                    </h4>
                    <form method="post" action="#">
                        @csrf
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                {{-- Mobile + Date Range --}}
                                <div class="row">
                                    <div class="form-group col-lg-6 mb-3">
                                        <label class="form-label">Enter Amount <sup>*</sup></label>
                                        <input id="input_phone" class="form-control" type="number" name="amount"
                                            placeholder="Enter Amount" required>
                                    </div>
                                    <div class="form-group col-lg-6 mb-3">
                                        <label class="form-label">Enter IFSC Code <sup>*</sup></label>
                                        <input id="input_ifsc" class="form-control" type="text" name="ifsc"
                                            placeholder="Enter IFSC Code" required>
                                    </div>
                                    <div class="form-group col-lg-6 mb-3">
                                        <label class="form-label">Enter Account Holder Name <sup>*</sup></label>
                                        <input id="input_account_holder" class="form-control" type="text"
                                            name="account_holder" placeholder="Enter Account Holder Name" required>
                                    </div>
                                    <div class="form-group col-lg-6 mb-3">
                                        <label class="form-label">Enter Account Number <sup>*</sup></label>
                                        <input id="input_account_number" class="form-control" type="text"
                                            name="account_number" placeholder="Enter Account Number" required>
                                    </div>
                                    <div class="form-group col-lg-8 mb-3">
                                        <label class="form-label">Enter Beneficiary Pan Number <sup>*</sup></label>
                                        <input id="input_beneficiary_pan" class="form-control" type="text"
                                            name="beneficiary_pan" placeholder="Enter Beneficiary Pan Number" required>
                                    </div>
                                    <div class="form-group col-lg-4 mb-3">

                                        <button class="btn btn-primary mt-3" type="submit">
                                            Verify PAN
                                        </button>
                                    </div>

                                    <div class="form-group col-lg-12 mb-3">
                                        <label class="form-label">Upload Rent Agreement <sup>*</sup></label>
                                        <input id="input_rent_agreement" class="form-control" type="file"
                                            name="rent_agreement" required>
                                    </div>

                                    <h5>Available Wallet Balance : ₹ 0</h5>
                                </div>

                                <button class="btn btn-primary mt-3" type="submit">
                                    Pay Now
                                </button>
                                <button class="btn btn-primary mt-3" type="submit">
                                    Pay Using Wallet
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection