<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ FIRM_NAME }} @if (isset($title) && !empty($title))
            | {{ $title }}
        @endif
    </title>

    @if (Auth::guard('admin')->user())
        <!-- plugins:css -->
        <link href="{{ assets_url('css', 'bootstrap.min.css') }}" rel="stylesheet">
        {{--
        <link href="{{ assets_url('css', 'jquery-ui.css') }}" rel="stylesheet"> --}}
        <link href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" rel="stylesheet" type="text/css"
            media="screen" />
        <link href="{{ assets_url('css', 'ajax.bootstrap.min.css') }}" rel="stylesheet">

        <link rel="stylesheet" href="{{ assets_url('select2/css', 'select2.min.css') }}">

        <script>
            var BASE_URL = '<?php echo url('/'); ?>';
        </script>
    @endif
    <link rel="stylesheet" href="{{ assets_url('css', 'font-awesome.css') }}">

    <link rel="stylesheet" href="{{ assets_url('css', 'style.css??v=5.0') }}">

    <link href="{{ assets_url('vendors/mdi/css', 'materialdesignicons.min.css') }}" rel="stylesheet">
    {{--
    <link rel="shortcut icon" href="{{ assets_url('images', 'favicon-32x32.png') }}" /> --}}
    <link rel="shortcut icon" href="{{ assets_url('images', 'favicon.ico') }}" />
</head>

<body>
    @if (Auth::guard('admin')->user())
        <div class="container-scroller" id="user_data">
            @include('admin.includes.header')
            <div class="container-fluid page-body-wrapper">
                @include('admin.includes.sidebar')
                @yield('content')
            </div>
        </div>
        <script src="{{ assets_url('js', 'jquery.min.js') }}"></script>
        <script src="{{ assets_url('js', 'jquery-ui.min.js') }}"></script>

        <script src="{{ assets_url('js', 'hoverable-collapse.js') }}"></script>
        <script src="{{ assets_url('js', 'misc.js') }}"></script>

        <script src="{{ assets_url('js', 'off-canvas.js') }}"></script>

        <!-- endinject -->

        <script type="text/javascript">
            setTimeout('$("#errorBlock").fadeOut();', 5000);
            setTimeout('$(".alert-danger").fadeOut();', 5000);
        </script>

        <!-- End custom js for this page -->

        <script src="{{ assets_url('select2/js', 'select2.min.js') }}"></script>
    @else
        @yield('content')
        <script src="{{ assets_url('js', 'jquery.min.js') }}"></script>
    @endif

    <script src="{{ assets_url('js', 'bootstrap.bundle.min.js') }}"></script>
    <script src="{{ assets_url('js', 'formValidation.min.js') }}"></script>
    <script src="{{ assets_url('js', 'Customjs.js?v=2.2') }}"></script>
    <!-- End custom js for this page -->
    @yield('scripts')

    <script>
        $('.select2').select2();
        // select2 start
        $('.select2').select2({
            templateSelection: function(data, container) {
                if (container) {
                    let customClass = $(data.element).data('class'); // Get class from data attribute
                    $(container).addClass(customClass); // Add class to selected option
                }
                return data.text;
            }
        });
        // select2 end
    </script>
</body>

</html>
