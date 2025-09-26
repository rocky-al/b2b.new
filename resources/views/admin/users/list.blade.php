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
                                    <i class="fa fa-users menu-icon"></i>
                                </span> User / Sub Admin Manager
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 text-center">
                @include('admin.includes.alert')
            </div>
            <!-- search form -->
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <h4> <i class="fa fa-search" aria-hidden="true"></i> Filter Your Results</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.user.search') }}" method="post" id="sortForm">
                                @csrf
                                <div class="row">

                                    <div class="col-md-3 form-group">
                                        <label for="user_type">Role</label>
                                        <select name="formData[user_type]" class="select2 form-control">
                                            <option value="" data-class="selectedOption">All</option>
                                            <option value="{{ USER }}" data-class="selectedOption"
                                                @if (isset($formData['user_type']) && $formData['user_type'] == '{{ USER }}') selected @endif>
                                                User</option>
                                            <option value="{{ SUB_ADMIN }}" data-class="selectedOption"
                                                @if (isset($formData['user_type']) && $formData['user_type'] == '{{ SUB_ADMIN }}') selected @endif>
                                                Sub Admin
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control" placeholder="Enter Name"
                                            name="formData[name]"
                                            value="{{ isset($formData['name']) && !empty($formData['name']) ? $formData['name'] : '' }}">
                                    </div>

                                    <div class="col-md-3 col-xs-6">
                                        <div class="form-group">
                                            <label class="control-label-heading"> Modified Date </label><input
                                                type="text" placeholder="Modified Date" id="modified_date"
                                                class="form-control"
                                                value="@if (isset($formData['modified_date'])) {{ $formData['modified_date'] }} @endif"
                                                name="formData[modified_date]" autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="col-md-3 form-group">
                                        <label for="status">Status</label>
                                        <select name="formData[status]" class="select2 form-control">
                                            <option value="" data-class="selectedOption">All</option>
                                            <option value="1" data-class="selectedOption"
                                                @if (isset($formData['status']) && $formData['status'] == '1') selected @endif>
                                                Activated</option>
                                            <option value="2" data-class="selectedOption"
                                                @if (isset($formData['status']) && $formData['status'] == '2') selected @endif>
                                                Deactivated
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <input type="hidden" name="sort" id="sortInput">
                                <input type="hidden" name="order" id="orderInput">

                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary" id="filter"><i
                                                class="fa fa-search"></i> Search</button>
                                        <a href="{{ route('admin.user.list') }}"><button class="m-l-lg btn btn-secondary"
                                                type="button">Reset</button></a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body table-container">
                    <table class="table table-striped b-t b-light">
                        <thead>
                            <tr>
                                <th><a href="javascript:void(0);" onclick="submitSort('id')">No</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('user_type')">Role</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('name')">Name</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('status')">Status</a></th>
                                <th><a href="javascript:void(0);" onclick="submitSort('updated_at')">Modified Date</a></th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$users->isEmpty())
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration + $users->firstItem() - 1 }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $user['user_type'])) }}</td>
                                        <td>{{ $user['name'] }}</td>
                                        <td>
                                            @if ($user['status'] == STATUS_ACTIVATED)
                                                <span class="badge badge-success" title="Activated">Activated</span>
                                            @else
                                                <span class="badge badge-danger" title="Deactivated">Deactivated</span>
                                            @endif
                                        </td>
                                        <td>{{ convertToAppTimezone($user['updated_at']) }}</td>

                                        <td>

                                            <a href="{{ route('admin.user.edit', $user['id']) }}" title="Edit"
                                                class="btn btn-rounded btn-sm btn-icon btn-info ">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            {{-- <a href="{{ route('admin.user.show', $user['id']) }}" title="View"
                                                class="btn btn-rounded btn-sm btn-icon btn-warning ">
                                                <i class="fa fa-eye"></i>
                                            </a> --}}

                                            @if ($user['status'] == STATUS_DEACTIVATED)
                                                <form action="{{ route('admin.user.change-status', $user['id']) }}"
                                                    method="POST" class="d-inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="{{ STATUS_ACTIVATED }}">
                                                    <button type="submit" title="Activate"
                                                        class="btn btn-rounded btn-sm btn-icon  btn-success mr-2 px-5"
                                                        onclick="return confirm('Are you sure active this user?')"><i
                                                            class="fa fa-check"></i></button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.user.change-status', $user['id']) }}"
                                                    method="POST" class="d-inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status"
                                                        value="{{ STATUS_DEACTIVATED }}">
                                                    <button type="submit" title="Deactivate"
                                                        class="btn btn-rounded btn-sm btn-icon  btn-danger mr-2 px-5"
                                                        onclick="return confirm('Are you sure deactive this user?')"><i
                                                            class="fa fa-ban"></i></button>
                                                </form>
                                            @endif

                                            <form action="{{ route('admin.user.destroy', $user['id']) }}" title="Delete"
                                                method="POST" class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-rounded btn-sm btn-icon  btn-danger mr-2 px-5"
                                                    onclick="return confirm('Are you sure deleting this user?')"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>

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
                    {{ $users->links() }}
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
