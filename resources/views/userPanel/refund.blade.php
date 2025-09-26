@extends('userPanel.layouts.app')
@section('content')
    <div class="container-fluid">
        <canvas class="particles"></canvas>

        <!-- ========== Page Title Start ========== -->
        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0">Refunds</h4>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->


        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Filter Your Results
                </h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <form class="row g-3">
                        <div class="col-md-4">
                            <label for="time_period" class="form-label">State</label>
                            <select class="form-select">
                                <option selected disabled value="">Choose...</option>
                                <option value="">Day</option>
                                <option value="">Week</option>
                                <option value="">Month</option>
                                <option value="">Year</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="from_date" class="form-label">Date Range</label>
                            <input type="text" id="range-datepicker" class="form-control"
                                placeholder="2018-10-03 to 2018-10-10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select">
                                <option selected disabled value="">Choose...</option>
                                <option value="">Pending</option>
                                <option value="">Pending</option>
                                <option value="">Pending</option>
                                <option value="">Pending</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Search</button>
                            <button class="btn btn-secondary" type="submit">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <style>
                    th {
                        cursor: pointer;
                    }

                    th.sort-asc::after {
                        content: " ▲";
                    }

                    th.sort-desc::after {
                        content: " ▼";
                    }
                </style>


                <div class="table-responsive">
                    <table class="table table-hover" id="sortableTable">
                        <thead>
                            <tr>
                                <th>Date Time</th>
                                <th>Transaction ID</th>
                                <th>B-Connect ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$refunds->isEmpty())
                                @foreach ($refunds as $transaction)
                                    <tr>
                                        <td>{{ convertToAppTimezone($transaction->created_at) }}</td>
                                        <td>{{ $transaction->trn_id }}</td>
                                        <td>{{ $transaction->b_connect }}</td>
                                        <td>${{ number_format($transaction->amount ?? 0, 2) }}</td>
                                        <td>
                                            @if ($transaction->status == 'refund_requested')
                                                <span class="badge badge-soft-info">Refund Requested</span>
                                            @elseif ($transaction->status == 'refunded')
                                                <span class="badge badge-soft-success">Refunded</span>
                                            @else
                                                <span class="badge badge-soft-secondary">{{ ucfirst($transaction->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href=""><span class="badge soft-info text-dark"
                                                    style="box-shadow: cornsilk;box-shadow: 1px 1px 1px 1px gray;">View</span></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No Refunds Found
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    {{ $refunds->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        document.getElementById("range-datepicker").flatpickr({
            mode: "range"
        })
    </script>
@endsection