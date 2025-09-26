@extends('admin.layouts.app')

@section('content')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="page-header">
                <div class="container">
                    <h3 class="page-title">
                        <span class="page-title-icon badge-primary text-white me-2">
                            <i class="fa fa-credit-card"></i>
                        </span> Transactions Manager
                    </h3>
                </div>
            </div>

            <div class="col-md-12 text-center">
                @include('admin.includes.alert')
            </div>

            <!-- Filter Form -->
            <div class="card">
                <div class="card-header">
                    <h4><i class="fa fa-search"></i> Filter Your Results</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.transaction.search') }}" method="post" id="sortForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label for="transaction_id">Transaction ID</label>
                                <input type="text" class="form-control" name="formData[transaction_id]"
                                    value="{{ $formData['transaction_id'] ?? '' }}" placeholder="Transaction ID">
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="type">Type</label>
                                <select name="formData[type]" class="form-control select2">
                                    <option value="" data-class="selectedOption">All</option>
                                    @foreach (transactionType() as $type_key => $type)
                                        <option value="{{ $type_key }}" data-class="selectedOption"
                                            {{ isset($formData['type']) && $formData['type'] == $type_key ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="status">Status</label>
                                <select name="formData[status]" class="form-control select2">
                                    <option value="" data-class="selectedOption">All</option>
                                    @foreach (transactionStatus() as $status_key => $status)
                                        <option value="{{ $status_key }}" data-class="selectedOption"
                                            {{ isset($formData['status']) && $formData['status'] == $status_key ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label for="date">Created Date</label>
                                <input type="text" placeholder="Created Date" class="form-control" id="created_at"
                                    name="formData[created_at]" value="{{ $formData['created_at'] ?? '' }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                        <a href="{{ route('admin.transaction.list', 'all') }}" class="btn btn-secondary">Reset</a>
                    </form>
                </div>
            </div>

            <!-- Transaction List -->
            <div class="card mt-3">
                <div class="card-body table-container">
                    <table class="table table-striped b-t b-light">
                        <thead>
                            <tr>
                                <th><a href="javascript:void(0);" onclick="submitSort('id')">No</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('transaction_id')">Txn ID</a></th>
                                <th>User</th>
                                <th><a href="javascript:void(0);" onclick="submitSort('type')">Type</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('amount')">Amount</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('status')">Status</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('created_at')">Created Date</a></th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $txn)
                                <tr>
                                    <td>{{ $loop->iteration + $transactions->firstItem() - 1 }}</td>
                                    <td>{{ $txn->transaction_id }}</td>
                                    <td>{{ $txn->user->name ?? 'N/A' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $txn->type)) }}</td>
                                    <td>{{ number_format($txn->amount, 2) }}</td>
                                    <td>
                                        @if ($txn->status == TRANSACTION_STATUS_SUCCESS)
                                            <span class="badge badge-success">Success</span>
                                        @elseif($txn->status == TRANSACTION_STATUS_FAILED)
                                            <span class="badge badge-danger">Failed</span>
                                        @elseif($txn->status == TRANSACTION_STATUS_REFUND_REQUESTED)
                                            <span class="badge badge-warning">Refund Requested</span>
                                        @elseif($txn->status == TRANSACTION_STATUS_REFUNDED)
                                            <span class="badge badge-info">Refunded</span>
                                        @else
                                            <span class="badge badge-secondary">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ convertToAppTimezone($txn->created_at) }}</td>
                                    <td>
                                        <a href="{{ route('admin.transaction.show', $txn->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        @if ($txn->status == 'refund_requested')
                                            <form action="{{ route('admin.transaction.refund', $txn->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Mark as Refunded?')">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No Transactions Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $("#created_at").datepicker({
            changeMonth: true,
            dateFormat: 'yy-mm-dd',
            changeYear: true,
            yearRange: '2022:' + ((new Date).getFullYear() + 1),
        });
    </script>
@endsection
