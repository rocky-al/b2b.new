@extends('userPanel.layouts.app')
@section('content')
    <div class="container-fluid">
        <canvas class="particles"></canvas>

        <!-- ========== Page Title Start ========== -->
        <!-- ========== Page Title Start ========== -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="mb-0">Complaint List</h4>
                </div>
            </div>
        </div>
        <!-- ========== Page Title End ========== -->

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
                                <th>S.No.</th>
                                <th>Type of Complaint</th>
                                <th>Complaint Disposition</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="fw-semibold">1</span></td>
                                <td>Transaction</td>
                                <td>Transaction Successful, Amount Debited but services not received</td>
                                <td><span class="badge badge-soft-warning">Pending</span></td>
                                <td>2025-09-18 20:38:23</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#exampleModalCenter">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="fw-semibold">1</span></td>
                                <td>Transaction</td>
                                <td>Transaction Successful, Amount Debited but services not received</td>
                                <td><span class="badge badge-soft-success">Resolve</span></td>
                                <td>2025-09-18 20:38:23</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#exampleModalCenter">View</button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="fw-semibold">1</span></td>
                                <td>Transaction</td>
                                <td>Transaction Successful, Amount Debited but services not received</td>
                                <td><span class="badge badge-soft-danger">Rejected</span></td>
                                <td>2025-09-18 20:38:23</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#exampleModalCenter">View</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- view modal --}}
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Complaint Detail
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sint, doloremque facere? Molestias
                        exercitationem dolorum sequi. Quis, exercitationem, dolor nulla eaque harum illo molestias minus
                        minima quam quidem, quasi ipsa rerum!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    {{-- <button type="button" class="btn btn-primary">Save changes</button> --}}
                </div>
            </div>
        </div>
    </div>
@endsection