@extends('admin.layouts.app')

@section('content')
    <script src="{{ assets_url('ckeditor', 'ckeditor.js') }}"></script>
    <div class="main-panel">

        <div class="content-wrapper">

            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-10 m_auto">
                                    <h3 class="page-title">
                                        <i class="fa fa-envelope" aria-hidden="true"></i> Edit Email Template
                                    </h3>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ route('admin.email-template.list') }}" class="btn btn-primary"
                                        style="">Back</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="col-md-12">
                                <center>@include('admin.includes.alert')</center>
                            </div>
                            <form class="pt-3" method="POST"
                                action="{{ route('admin.email-template.update', $email_template['id']) }}"
                                enctype="multipart/form-data" id="email_template" name="email_template">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="email_name">Email Name <span class="required_field">*</span></label>
                                    <input type="text" name="email_name"
                                        class="form-control @error('email_name') is-invalid @enderror" id="email_name"
                                        placeholder="Enter Email Name"
                                        value="{{ old('email_name', $email_template['email_name']) }}">
                                    @error('email_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email_subject">Email Subject <span class="required_field">*</span></label>
                                    <input type="text" name="email_subject"
                                        class="form-control @error('email_subject') is-invalid @enderror" id="email_subject"
                                        placeholder="Enter Email Subject"
                                        value="{{ old('email_subject', $email_template['email_subject']) }}">
                                    @error('email_subject')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="control-label-heading"> Email Content <span
                                            class="required_field">*</span>
                                    </label>
                                    <textarea name="email_content" id="email_content" class="form-control" rows="5" placeholder="Enter Email Content">{{ old('email_content', $email_template['email_content']) }}</textarea>
                                    @error('email_content')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <!-- Error message container for CKEditor validation -->
                                    <span class="help-block" id="error_email_content"></span>
                                </div>

                                <button type="submit" class="btn btn-primary me-2">Submit</button>
                                <a href="{{ route('admin.email-template.list') }}" class="btn btn-secondary">Cancel</a>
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
    {{-- <script>
        $(document).ready(function() {
            CKEDITOR.replace('email_content', {
                fullPage: false,
                allowedContent: true,
                autoGrow_onStartup: true,
                enterMode: CKEDITOR.ENTER_BR
            }).on('key',
                function(e) {
                    setTimeout(function() {
                        document.getElementById('email_content').value = e.editor.getData();
                    }, 10);

                });
        });
    </script> --}}
    <script>
        $(document).ready(function() {
            var editor = CKEDITOR.replace('email_content', {
                fullPage: false,
                allowedContent: true,
                autoGrow_onStartup: true,
                enterMode: CKEDITOR.ENTER_BR
            });

            // Sync CKEditor data to textarea on change
            editor.on('change', function() {
                $('#email_content').val(editor.getData());
            });

            // Before form submit, update textarea value and check validity
            $('#email_template').on('submit', function(e) {
                $('#email_content').val(editor.getData());
                if (!$('#email_content').val().trim()) {
                    const errorElement = $(`#error_email_content`);
                    errorElement.text('The Email Content is required.');
                    e.preventDefault();
                    $('button').attr('disabled', false);
                } else {
                    $(`#error_email_content`).text(""); // Clear error message
                }
            });
        });
    </script>
    <script>
        // validate form
        $('#email_template').bootstrapValidator({
            excluded: [':disabled', ':hidden', ':not(:visible)'], // Exclude hidden or disabled fields
            feedbackIcons: {
                valid: 'glyphicon glyphicon-ok', // Use these for Bootstrap 3
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                "category_id": {
                    validators: {
                        notEmpty: {
                            message: 'The Category is required.'
                        }
                    }
                },
                "email_name": {
                    validators: {
                        notEmpty: {
                            message: 'The Email Name is required.'
                        }
                    }
                },
                "email_subject": {
                    validators: {
                        notEmpty: {
                            message: 'The Email Subject is required.'
                        }
                    }
                },
            }
        });

        /* $("#email_template").on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            // Initialize a flag to track validation status
            let hasError = false;
            let firstErrorElement = null; // Track the first error to scroll to

            // Manually validate CKEditor fields
            let editorContent = document.querySelector(`#email_content`)
                .editorInstance?.getData().trim();

            if (!editorContent) {
                const errorElement = $(`#error_email_content`);
                errorElement.text('The Email Content is required.');

                if (!firstErrorElement) {
                    firstErrorElement = errorElement[0]; // Set the first error element
                }

                hasError = true; // Set flag to indicate error
            } else {
                $(`#error_email_content`).text(""); // Clear error message
            }

            // Scroll to the first error if there are validation errors
            if (hasError && firstErrorElement) {
                firstErrorElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            } else {
                // No errors, submit the form
                this.submit(); // Use `this` to avoid re-triggering the event
            }
        }); */
    </script>
@endsection
