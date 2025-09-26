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
                                Raise Complaint
                            </h2>
                            <h4 class="text-black mb-0 fw-bold">
                                Complaint Registration Options
                            </h4>
                            <form action="#">
                                <hr>
                                <div class="row">
                                    <div class="col-lg-6 text-black">
                                        <input type="radio" value="mobile_number" name="option" class="option" checked>
                                        <b>Mobile No +
                                            Date Range</b>
                                        <input type="radio" value="transaction_id" name="option" class="option">
                                        <b>B-connect
                                            Transaction ID</b>
                                    </div>
                                    <div class="col-12">
                                        <div id="mobile_number_div">
                                            <div class="form-group">
                                                <label class="input_title" for="input_phone">Mobile
                                                    Number<sup>*</sup></label>
                                                <input id="input_phone" class="form-control" type="tel" name="phone"
                                                    placeholder="+91 0123456789" required>
                                            </div>
                                            <h5 class="text-black">Date Range</h5>
                                            <div class="row">
                                                <div class="form-group col-lg-6">
                                                    <label class="input_title" for="input_phone">From
                                                        Date<sup>*</sup></label>
                                                    <input class="form-control" placeholder="From Date" type="text"
                                                        name="name" id="from_date" readonly>
                                                </div>
                                                <div class="form-group col-lg-6">
                                                    <label class="input_title" for="input_phone">To Date<sup>*</sup></label>
                                                    <input class="form-control" id="to_date" type="text"
                                                        placeholder="To Date" name="email" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="b_connect_div" class="mb-3" style="display: none;">
                                            <div class="form-group">
                                                <label class="input_title" for="input_phone">B-connect Transaction
                                                    ID<sup>*</sup></label>
                                                <input id="transaction_id" class="form-control" type="text"
                                                    name="transaction_id" placeholder="Enter Transaction Reference ID"
                                                    required>
                                            </div>
                                        </div>

                                        <h4 class="text-black mb-0 fw-bold">
                                            Complaint Details
                                        </h4>
                                        <hr>
                                        <div class="form-group">
                                            <label class="input_title" for="type_of_complaint">Type of
                                                Complaint<sup>*</sup></label>
                                            <select name="type_of_complaint" id="type_of_complaint"
                                                class="form-control form-select">
                                                <option value="">--Select--</option>
                                                <option value="transaction">Transaction</option>
                                                <option value="service">Service</option>
                                                <option value="technical">Technical</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="input_title" for="input_phone">Complaint
                                                Disposition<sup>*</sup></label>
                                            <select id="complaintDisposition" class="form-control form-select">
                                                <option value="">Select Complaint Disposition</option>
                                                <option value="amount_debited_service_not_received">
                                                    Transaction Successful, Amount Debited but services not received
                                                </option>
                                                <option value="amount_debited_service_disconnected">
                                                    Transaction Successful, Amount Debited but Service Disconnected or
                                                    Service Stopped
                                                </option>
                                                <option value="amount_debited_late_payment_surcharge">
                                                    Transaction Successful, Amount Debited but Late Payment Surcharge
                                                    Charges add in next bill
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
                                                    Payment information not received from Biller or Delay in receiving
                                                    payment information from the
                                                    Biller
                                                </option>
                                                <option value="bill_paid_amount_not_adjusted">
                                                    Bill Paid but Amount not adjusted or still showing due amount
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="input_title" for="input_phone">Complaint
                                                Description<sup>*</sup></label>
                                            <textarea name="complaint_description" class="form-control" id="complaint_description"
                                                placeholder="Please Provide detailed description of your complaint..."></textarea>
                                        </div>

                                        <button class="btn text-dark mt-3" type="submit">
                                            <span class="btn_label">Submit Complaint</span>
                                        </button>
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
            $(".option").change(function() {
                if ($(this).val() === "mobile_number") {
                    $("#mobile_number_div").show();
                    $("#b_connect_div").hide();
                } else if ($(this).val() === "transaction_id") {
                    $("#mobile_number_div").hide();
                    $("#b_connect_div").show();
                }
            });
        });
    </script>

    <script src="{{ assets_url('js', 'jquery-ui.min.js') }}"></script>
    <link href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"
        media="screen" />
    <script>
        $("#from_date").datepicker({
            changeMonth: true,
            dateFormat: 'yy-mm-dd',
            changeYear: true,
            yearRange: '2022:' + ((new Date).getFullYear() + 1),
            onchange: function(selectedDate) {
                $("#to_date").datepicker("option", "minDate", selectedDate);
            },
            onClose: function(selectedDate) {
                $("#to_date").datepicker("option", "minDate", selectedDate);
            }
        });

        $("#to_date").datepicker({
            changeMonth: true,
            dateFormat: 'yy-mm-dd',
            changeYear: true,
            yearRange: '2022:' + ((new Date).getFullYear() + 1),
            minDate: $("#from_date").val() ? $("#from_date").val() : null,
            onClose: function(selectedDate) {
                $("#from_date").datepicker("option", "maxDate", selectedDate);
            }
        });
    </script>
@endsection
