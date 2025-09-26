@extends('layouts.app')
@section('content')
    <main class="page_content">
        <section class="contact_section section_space hero_payment_solutions">
            <canvas class="particles"></canvas>
            <canvas class="particles"></canvas>
            <div class="container">
                <div class="row">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-10">
                        <div class="comment_form p-lg-5">
                            <h2 class="text-black text-center">
                                Fetch Your Bill
                            </h2>
                            <form action="#">
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="input_title" for="type_of_complaint">Electricity Provider</label>
                                            <select name="type_of_complaint" id="type_of_complaint"
                                                class="form-control form-select">
                                                <option value="">--Select Provider--</option>
                                                @foreach ($providers as $pro)
                                                    <option value="{{ $pro['id'] }}">{{ $pro['name'] }}</option>
                                                @endforeach

                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="input_title" for="input_phone">Consumer / K Number</label>
                                            <input id="input_phone" class="form-control" type="text" name="phone"
                                                placeholder="Enter Consumer / K Number">
                                        </div>

                                        <div id="bill-details" style="display: none;">
                                            <div class="bill-card">
                                                <table>
                                                    <tr>
                                                        <td>Customer Name</td>
                                                        <td>Rajesh Kumar</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Biller Name</td>
                                                        <td>Tata Power</td>
                                                    </tr>
                                                    <tr>
                                                        <td>K/Account Number</td>
                                                        <td>4654654963541</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bill Number</td>
                                                        <td>EB202508291037</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bill Date</td>
                                                        <td>26/8/2025</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Due Date</td>
                                                        <td>5/9/2025</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bill Amount</td>
                                                        <td>₹ 653.08</td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <div class="form-group mt-3">
                                                <label class="input_title" for="input_phone">Bill Amount </label>
                                                <input id="input_phone" readonly class="form-control" type="text"
                                                    name="phone" placeholder="Auto-filled after fetch">
                                            </div>
                                        </div>


                                        <button class="btn text-dark mt-3" id="fetch-bill" type="button">
                                            <span class="btn_label">Fetch Bill</span>
                                        </button>
                                        <button class="btn text-dark mt-3" id="pay-bill" style="display: none;"
                                            type="button">
                                            <span class="btn_label">Pay Bill</span>
                                        </button>
                                        <small class="text-muted">Fetch the latest bill to view amount and due date. Then
                                            proceed to payment.</small>


                                        <div class="success-card" id="payment-success" style="display: none;">
                                            <div class="success-header">
                                                <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}"
                                                    alt="Logo Left" class="logo_tint">
                                                <span class="checkmark"><i class="fa fa-check-circle"></i></span>
                                                <img src="{{ assets_url('front/images/logo/my', 'b-assured-logo.png') }}"
                                                    alt="Logo Right" style="height: 90px;">
                                            </div>

                                            <div class="success-message">
                                                <h2>Payment Successful!</h2>
                                                <p class="text-white">Your electricity bill has been paid successfully.</p>
                                            </div>

                                            <a href="#" class="btn btn-blue" id="view-receipt"><i
                                                    class="fa fa-file-invoice"></i> View
                                                Receipt</a>
                                            <br>
                                            <br>
                                            <div class="view-receipt" id="receipt-details" style="display: none;">
                                                <h4 class="text-success text-center">Payment Receipt</h4>
                                                <table>
                                                    <tr>
                                                        <td>Transaction Reference Number (BBPS):</td>
                                                        <td>eefkjodfjdklfoifjio</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bank Reference Number:</td>
                                                        <td>11215615454</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Approval Reference Number:</td>
                                                        <td>4654654963541</td>
                                                    </tr>
                                                    <tr>
                                                        <td>B-connect Transaction ID:</td>
                                                        <td>EB202508291037</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Payer Mobile Number:</td>
                                                        <td>+910231456789</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Payment Channel:</td>
                                                        <td>Onlline</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Biller Name:</td>
                                                        <td>tata</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Biller ID:</td>
                                                        <td>TATA 1868</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Biller Date:</td>
                                                        <td>5/9/2025</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bill Due Date:</td>
                                                        <td>5/9/2025</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Customer Name:</td>
                                                        <td>Vidit</td>
                                                    </tr>
                                                    <tr>
                                                        <td>K Number:</td>
                                                        <td>2316158155434545</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bill Paid Amount:</td>
                                                        <td>₹ 653.08</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Bill Charges:</td>
                                                        <td>₹ 2.5</td>
                                                    </tr>
                                                    <tr>
                                                        <td>CCF:</td>
                                                        <td>₹ 0.5</td>
                                                    </tr>
                                                    <hr>
                                                    <tr>
                                                        <td class="fw-bold">Total Amount:</td>
                                                        <td>₹ 684.48</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Bill Paid Date and Time:</td>
                                                        <td>5/9/2025 10:00 AM</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Transaction Status:</td>
                                                        <td class="text-success">Success</td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <br>
                                            <a href="#" class="btn btn-green"><i class="fa fa-download"></i> Download
                                                Receipt</a>
                                            <a href="{{ route('front.fetch-bill') }}" class="btn btn-gray"><i
                                                    class="fa fa-arrow-left"></i> Back to
                                                Payment</a>
                                        </div>
                                        <br>

                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                </div>
            </div>
        </section>
        <br>
    </main>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $("#view-receipt").on("click", function(e) {
                e.preventDefault();
                $("#receipt-details").slideToggle("fast");
            });
        });

        $(document).ready(function() {
            $("#fetch-bill").on("click", function() {
                // Simulate fetching bill details
                $("#bill-details").slideDown("fast");
                $("#pay-bill").show();
                $("#fetch-bill").hide();
            });

            $("#pay-bill").on("click", function() {
                $("#payment-success").slideDown("fast");
            });
        });
    </script>
@endsection
