@extends('admin.layouts.app')

@section('content')<!-- main panel -->
    <div class="main-panel">

        <div class="content-wrapper">
            <div class="page-header">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 pd_0">
                            <h3 class="page-title">
                                <span class="page-title-icon badge-primary text-white me-2">
                                    <i class="fa fa-envelope menu-icon"></i>
                                </span> Email Templates
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 text-center">
                @include('admin.includes.alert')
            </div>

            <div class="card">
                <div class="card-body table-container">
                    <table class="table table-striped b-t b-light">
                        <thead>
                            <tr>
                                <th><a href="javascript:void(0);" onclick="submitSort('id')">No</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('email_name')">Email Name</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('email_subject')">Email Subject</a>
                                </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$email_templates->isEmpty())
                                @foreach ($email_templates as $email_template)
                                    <tr>
                                        <td>{{ $loop->iteration + $email_templates->firstItem() - 1 }}</td>
                                        <td>{{ $email_template['email_name'] }}</td>
                                        <td>
                                            {{ $email_template['email_subject'] }}
                                        </td>

                                        <td>

                                            @if (Auth::guard('admin')->user()->user_type == SUPER_ADMIN ||
                                                    (Auth::guard('admin')->user()->user_type == ADMIN &&
                                                        checkModulePermissions(Auth::guard('admin')->user(), EMAIL_TEMPLATE_MANAGER_MODULE_ID, [
                                                            ADD_EDIT_PERMISSION_ID,
                                                        ])))
                                                <a href="{{ route('admin.email-template.edit', $email_template['id']) }}"
                                                    title="Edit" class="btn btn-rounded btn-sm btn-icon btn-info ">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10" style="text-align: center;">
                                        No Data Found
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    {{ $email_templates->links() }}
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>

@endsection

@section('scripts')
    <script>
        let sortBy = "{{ $sorting['sortBy'] }}";
        let sortOrder = "{{ $sorting['sortOrder'] }}";

        $("#modified_date").datepicker({
            changeMonth: true,
            dateFormat: 'yy-mm-dd',
            changeYear: true,
            yearRange: '2022:' + ((new Date).getFullYear() + 1),
            onClose: function(selectedDate) {
                $("#to_date").datepicker("option", "minDate", selectedDate);
            }
        });
    </script>
@endsection
