@extends('admin.layouts.app')

@section('content')
    <!-- main panel -->
    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="page-title">
                                <i class="fa fa-cogs" aria-hidden="true"></i> System Setting
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12 text-center">
                                @include('admin.includes.alert')
                            </div>
                            <form class="" method="POST" action="{{ route('admin.setting') }}"
                                enctype="multipart/form-data" id="category" name="category">
                                @csrf

                                @foreach ($setting as $setting_item)
                                    <div class="form-group">
                                        <label for="setting_item">{{ $setting_item['setting_key'] }}</label>
                                        <input type="text" name="setting_item_{{ $setting_item['id'] }}"
                                            class="form-control" placeholder="{{ $setting_item['setting_key'] }}"
                                            value="{{ $setting_item['setting_value'] ?? '' }}">
                                    </div>
                                @endforeach

                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                <a href="{{ route('admin.setting') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>
@endsection
