@extends('admin.layouts.app')

@section('content')
    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-10 m_auto">
                                    <h3 class="page-title">
                                        <i class="fa fa-address-book" aria-hidden="true"></i> Add Provider
                                    </h3>
                                </div>
                                <!-- <div class="col-md-2"> -->
                                <div class="col-12 col-md-2 d-flex justify-content-start justify-content-md-end">
                                    <a href="{{ route('admin.provider.search') }}" class="btn btn-primary"
                                        style="">Back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12">
                                <center>@include('admin.includes.alert')</center>
                            </div>
                            <form class="" method="POST" action="{{ route('admin.provider.store') }}"
                                enctype="multipart/form-data" id="add_provider" name="add_provider">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Name <span class="required_field">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror" id="name"
                                        placeholder="Enter Name" value="{{ old('name', request()->input('name')) }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="image">Image <span class="required_field">*</span></label>
                                    <input type="file" name="image"
                                        class="form-control @error('image') is-invalid @enderror" id="image"
                                        value="{{ old('image', request()->input('image')) }}" accept=".jpg,.jpeg,.png">
                                    <small class="form-text text-muted">
                                        Allowed file types: jpg, jpeg, png. Max size: 2MB.
                                    </small>
                                    <br>
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                <a href="{{ route('admin.provider.search') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>
@endsection
