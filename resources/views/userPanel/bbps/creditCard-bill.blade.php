@extends('userPanel.layouts.app')
@section('content')
    <div class="container-fluid">
        <canvas class="particles"></canvas>

        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0">Credit Card  Bill Payments</h4>
                </div>
            </div>
        </div>

        {{-- form --}}
        <div class="card">
            <div class="card-body">
                <div class="comment_form">
                    <h4 class="mb-0 fw-bold text-center">Fetch Your Bill</h4>
                    <form action="#" method="post">
                        @csrf
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                {{-- Provider --}}
                                <div class="form-group mb-3">
                                    <label class="form-label" for="provider">Electricity Provider <sup>*</sup></label>
                                    <select name="provider" id="provider" class="form-control form-select" required>
                                        <option value="">--Select Provider--</option>
                                        @foreach ($providers as $pro)
                                            <option value="{{ $pro['id'] }}">{{ $pro['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Consumer / K Number --}}
                                <div class="form-group mb-3">
                                    <label class="form-label" for="consumer_no">Consumer / K Number <sup>*</sup></label>
                                    <input id="consumer_no" class="form-control" type="text" name="consumer_no"
                                        placeholder="Enter Consumer / K Number" required>
                                </div>

                                {{-- Bill Details --}}
                                <div id="bill-details" class="mb-3" style="display: none;">
                                    <div class="card border p-3">
                                        <h5 class="fw-bold">Bill Details</h5>
                                        <table class="table table-sm mb-0">
                                            <tbody>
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
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="form-group mt-3">
                                        <label class="form-label">Bill Amount </label>
                                        <input readonly class="form-control" type="text" value="₹ 653.08"
                                            placeholder="Auto-filled after fetch">
                                    </div>
                                </div>

                                {{-- Buttons --}}
                                <button class="btn btn-primary mt-3" id="fetch-bill" type="button">
                                    Fetch Bill
                                </button>
                                <button class="btn btn-success mt-3" id="pay-bill" style="display: none;" type="button">
                                    Pay Bill
                                </button>
                                <small class="text-muted d-block mt-2">Fetch the latest bill to view amount and due date,
                                    then proceed to payment.</small>

                                {{-- Payment Success --}}
                                <div class="card mt-4 p-3 bg-light" id="payment-success" style="display: none;">

                                    <style>
                                        .success-header {
                                            padding: 15px;
                                            border-radius: 8px;
                                            margin-bottom: 20px;
                                            display: flex;
                                            justify-content: space-between;
                                            align-items: center;
                                        }
                                        .button-header {
                                            padding: 15px;
                                            border-radius: 8px;
                                            margin-bottom: 20px;
                                            display: flex;
                                            justify-content: center;
                                            gap: 20px;
                                        }
                                    </style>
                                    <div class="success-header">
                                        <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}" alt="Logo Left"
                                            class="logo_tint" style="height: 90px;">
                                        <span class="checkmark">
                                            <svg width="100px" height="100px" viewBox="0 0 36 36"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img"
                                                class="iconify iconify--twemoji rounded-circle" preserveAspectRatio="xMidYMid meet">
                                                <path fill="#77B255"
                                                    d="M36 32a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4h28a4 4 0 0 1 4 4v28z">
                                                </path>
                                                <path fill="#FFF"
                                                    d="M29.28 6.362a2.502 2.502 0 0 0-3.458.736L14.936 23.877l-5.029-4.65a2.5 2.5 0 1 0-3.394 3.671l7.209 6.666c.48.445 1.09.665 1.696.665c.673 0 1.534-.282 2.099-1.139c.332-.506 12.5-19.27 12.5-19.27a2.5 2.5 0 0 0-.737-3.458z">
                                                </path>
                                            </svg>
                                        </span>
                                        <img src="{{ assets_url('front/images/logo/my', 'b-assured-logo.png') }}"
                                            alt="Logo Right" style="height: 90px;">
                                    </div>
                                    <div class="text-center">
                                        <h5 class="text-success"><i class="fa fa-check-circle"></i> Payment Successful!</h5>
                                        <p>Your electricity bill has been paid successfully.</p>
                                    </div>

                                    <div class="button-header">
                                        <a href="#" class="btn btn-outline-primary btn-sm" id="view-receipt">
                                            <i class="fa fa-file-invoice"></i> View Receipt
                                        </a>
                                        <a href="#" class="btn btn-outline-success btn-sm" id="view-receipt">
                                            <i class="fa fa-file-invoice"></i> Download Receipt
                                        </a>
                                        <a href="{{ route('front.electricity-bill-payment') }}"
                                            class="btn btn-outline-info btn-sm" id="view-receipt">
                                            <i class="fa fa-file-invoice"></i> Back to Payment
                                        </a>
                                    </div>

                                    <div class="mt-3" id="receipt-details" style="display: none;">
                                        <h6 class="fw-bold text-success">Payment Receipt</h6>
                                        <table class="table table-sm mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>Transaction Reference Number (BBPS):</td>
                                                    <td>eefkjodfjdklfoifjio</td>
                                                </tr>
                                                <tr>
                                                    <td>Bank Reference Number:</td>
                                                    <td>11215615454</td>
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
                                                    <td>Biller Name:</td>
                                                    <td>Tata Power</td>
                                                </tr>
                                                <tr>
                                                    <td>Bill Paid Amount:</td>
                                                    <td>₹ 653.08</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Transaction Status:</td>
                                                    <td class="text-success">Success</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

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
            const viewReceiptBtn = document.getElementById("view-receipt");
            const receiptDetails = document.getElementById("receipt-details");
            const fetchBillBtn = document.getElementById("fetch-bill");
            const payBillBtn = document.getElementById("pay-bill");
            const billDetails = document.getElementById("bill-details");
            const paymentSuccess = document.getElementById("payment-success");

            // Toggle receipt details
            if (viewReceiptBtn) {
                viewReceiptBtn.addEventListener("click", function(e) {
                    e.preventDefault();
                    receiptDetails.style.display =
                        receiptDetails.style.display === "none" || receiptDetails.style.display === "" ?
                        "block" :
                        "none";
                });
            }

            // Fetch bill
            if (fetchBillBtn) {
                fetchBillBtn.addEventListener("click", function() {
                    billDetails.style.display = "block";
                    payBillBtn.style.display = "inline-block";
                    fetchBillBtn.style.display = "none";
                });
            }

            // Pay bill
            if (payBillBtn) {
                payBillBtn.addEventListener("click", function() {
                    paymentSuccess.style.display = "block";
                });
            }
        });
    </script>
@endsection
