@extends('admin.layouts.app')

@section('content')
    <script src="{{ assets_url('ckeditor', 'ckeditor.js') }}"></script>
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
                                        <i class="fa fa-file-text-o" aria-hidden="true"></i> Edit Page
                                    </h3>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ route('admin.page.search') }}" class="btn btn-primary"
                                        style="">Back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12 text-center">
                                @include('admin.includes.alert')
                            </div>
                            <form class="pt-3" method="POST" action="{{ route('admin.page.update', $page['id']) }}"
                                enctype="multipart/form-data" id="page" name="page">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="title">Title <span class="required_field">*</span></label>
                                    <input type="text" name="title"
                                        class="form-control @error('title') is-invalid @enderror" id="title"
                                        placeholder="Enter Title"
                                        value="{{ !empty(request()->input('title')) ? old('title', request()->input('title')) : $page['title'] }}">
                                    @error('title')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="control-label-heading"> Content <span class="required_field">*</span>
                                    </label>
                                    <textarea name="content" id="content" class="form-control" rows="5" placeholder="Enter Content">{{ old('content', $page['content']) }}</textarea>
                                    @error('content')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <!-- Error message container for CKEditor validation -->
                                    <span class="help-block" id="error_content"></span>
                                </div>

                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                <a href="{{ route('admin.page.search') }}" class="btn btn-secondary">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.includes.footer')
    </div>
@endsection


@section('scripts')
    <script>
        $(document).ready(function() {
            var editor = CKEDITOR.replace('content', {
                fullPage: false,
                allowedContent: true,
                autoGrow_onStartup: true,
                enterMode: CKEDITOR.ENTER_BR
            });

            // Sync CKEditor data to textarea on change
            editor.on('change', function() {
                $('#content').val(editor.getData());
            });

            // Before form submit, update textarea value and check validity
            $('#page').on('submit', function(e) {
                $('#content').val(editor.getData());
                if (!$('#content').val().trim()) {
                    const errorElement = $(`#error_content`);
                    errorElement.text('The Content is required.');
                    e.preventDefault();
                    $('button').attr('disabled', false);
                } else {
                    $(`#error_content`).text(""); // Clear error message
                }
            });
        });
    </script>
    <script>
        // validate form
        $('#page').bootstrapValidator({
            excluded: [':disabled', ':hidden', ':not(:visible)'], // Exclude hidden or disabled fields
            feedbackIcons: {
                valid: 'glyphicon glyphicon-ok', // Use these for Bootstrap 3
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                "title": {
                    validators: {
                        notEmpty: {
                            message: 'The Title is required.'
                        }
                    }
                },
            }
        });
    </script>
@endsection
