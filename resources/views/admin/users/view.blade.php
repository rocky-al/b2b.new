@extends('admin.layouts.app')

@section('content')
    <!-- main panel -->
    <div class="main-panel">

        <div class="content-wrapper">
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-10 m_auto">
                                    <h3 class="page-title">
                                        <i class="fa fa-eye" aria-hidden="true"></i> View User
                                    </h3>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ route('admin.user.search') }}" class="btn btn-primary"
                                        style="">Back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive">
                                <tr>
                                    <td>Name</td>
                                    <td>{{ $user['name'] }}</td>

                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>{{ $user['email'] }}</td>

                                </tr>
                                <tr>
                                    <td>Phone Number</td>
                                    <td>{{ $user['phone_number'] }}</td>

                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                        @if ($user['status'] == STATUS_ACTIVATED)
                                            <span class="badge badge-success" title="Activated">Activated</span>
                                        @else
                                            <span class="badge badge-danger" title="Deactivated">Deactivated</span>
                                        @endif
                                    </td>

                                </tr>
                                <tr>
                                    <td>Created at</td>
                                    <td>{{ convertToAppTimezone($user['created_at']) }}</td>
                                </tr>


                                <tr>
                                    <td>Updated at</td>
                                    <td>{{ convertToAppTimezone($user['updated_at']) }}</td>

                                </tr>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>
@endsection
