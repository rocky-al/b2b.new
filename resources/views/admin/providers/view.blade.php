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
                                        <i class="fa fa-eye" aria-hidden="true"></i> View Provider
                                    </h3>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ route('admin.provider.search') }}" class="btn btn-primary"
                                        style="">Back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-responsive">
                                <tr>
                                    <td>Name</td>
                                    <td>{{ $provider['name'] }}</td>

                                </tr>
                                <tr>
                                    <td>Image</td>
                                    <td>
                                        <img src="{{ get_files('providers/' . $provider['id'] . '/' . $provider['image']) }}"
                                            alt="Provider Image" class="mt-2" style="width: 100px; height: auto;">
                                    </td>

                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                        @if ($provider['status'] == STATUS_ACTIVATED)
                                            <span class="badge badge-success" title="Activated">Activated</span>
                                        @else
                                            <span class="badge badge-danger" title="Deactivated">Deactivated</span>
                                        @endif
                                    </td>

                                </tr>
                                <tr>
                                    <td>Created at</td>
                                    <td>{{ convertToAppTimezone($provider['created_at']) }}</td>
                                </tr>


                                <tr>
                                    <td>Updated at</td>
                                    <td>{{ convertToAppTimezone($provider['updated_at']) }}</td>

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
