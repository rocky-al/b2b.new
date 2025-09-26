@extends('layouts.app')

@section('content')
    <main class="page_content">
        <section class="hero_payment_solutions">
            <canvas class="particles"></canvas>
            <div class="col-lg-12">
                <div class="comment_form p-lg-5">
                    <div class="heading_block">
                        <h2 class="text-black">
                            Filter Your Results
                        </h2>

                    </div>
                    <form action="#">
                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="input_title" for="input_email">Time Period</label>
                                    <select name="" id="" class="form-select">
                                        <option value="">--Select--</option>
                                        <option value="pending">Day</option>
                                        <option value="pending">Week</option>
                                        <option value="pending">Month</option>
                                        <option value="pending">Year</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="input_title" for="input_name">From Date</label>
                                    <input class="form-control" placeholder="From Date" type="text" name="name"
                                        id="from_date" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="input_title" for="input_email">To Date</label>
                                    <input class="form-control" id="to_date" type="text" placeholder="To Date"
                                        name="email" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="input_title" for="input_email">Status</label>
                                    <select name="" id="" class="form-select">
                                        <option value="">--Select--</option>
                                        <option value="pending">Pending</option>
                                        <option value="pending">Pending</option>
                                        <option value="pending">Pending</option>
                                        <option value="pending">Pending</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <button class="btn text-dark" type="submit">
                                        <span class="btn_label">Search</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
        <div class="container-fluid">
            <div class="table-responsive">
                <table class="table table-striped b-t b-light ">
                    <thead class="table-dark" style="width: 100%;">
                        <tr>
                            <th style="width: 10%;">Date time</th>
                            <th>Transaction ID</th>
                            <th> B-Connect ID</th>
                            <th>Amount</th>
                            <th style="width: 10% !important;">Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!$transactions->isEmpty())
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td>{{ convertToAppTimezone($transaction->created_at) }}</td>
                                    <td>{{ $transaction->trn_id }}</td>
                                    <td>{{ $transaction->b_connect }}</td>
                                    <td>${{ number_format($transaction->amount ?? 0, 2) }}</td>
                                    <td>
                                        @if ($transaction->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif ($transaction->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="badge bg-warning text-dark"
                                            style="box-shadow: cornsilk; box-shadow: 1px 1px 1px 1px gray;"
                                            data-bs-toggle="modal" data-bs-target="#viewRefundModal">Refund</button>
                                        <a href=""><span class="badge bg-info text-dark"
                                                style="box-shadow: cornsilk;box-shadow: 1px 1px 1px 1px gray;">View</span></a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No Transactions Found
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                {{ $transactions->links() }}
            </div>
        </div>
        <br>

        <div class="modal fade" id="viewRefundModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel">
                            Refund Notes</h5>
                    </div>
                    <div class="modal-body">
                        <textarea name="refund" class="form-control" placeholder="Enter Notes" id=""></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="badge bg-info" data-bs-dismiss="modal">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection


@section('scripts')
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
