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
                                    <i class="fa fa-file-text-o menu-icon"></i>
                                </span> Pages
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
                            <form action="{{ route('admin.page.search') }}" method="post" id="sortForm">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3 form-group">
                                        <label for="title">Title</label>
                                        <input type="text" class="form-control" placeholder="Enter Title"
                                            name="formData[title]"
                                            value="{{ isset($formData['title']) && !empty($formData['title']) ? $formData['title'] : '' }}">
                                    </div>
                                </div>

                                <input type="hidden" name="sort" id="sortInput">
                                <input type="hidden" name="order" id="orderInput">

                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary" id="filter"><i
                                                class="fa fa-search"></i> Search</button>
                                        <a href="{{ route('admin.page.list') }}"><button class="m-l-lg btn btn-secondary"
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
                                <th><a href="javascript:void(0);" onclick="submitSort('title')">Title</a></th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!$pages->isEmpty())
                                @foreach ($pages as $page)
                                    <tr>
                                        <td>{{ $loop->iteration + $pages->firstItem() - 1 }}</td>
                                        <td>{{ $page['title'] }}</td>

                                        <td>
                                            <a href="{{ route('admin.page.edit', $page['id']) }}" title="Edit"
                                                class="btn btn-rounded btn-sm btn-icon btn-info ">
                                                <i class="fa fa-edit"></i>
                                            </a>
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
                    {{ $pages->links() }}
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
    </script>
@endsection
