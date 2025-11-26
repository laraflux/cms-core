<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ get_option('site_title') }} - @yield('title')</title>
    <!-- site favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ load_image(file_by_id(get_option('favicon'))) }}">
    <!-- bootstrap 4  -->
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap.min.css') }}">
    <!-- bootstrap toggle  -->
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap-toggle.min.css') }}">
    <!-- fontawesome 5  -->
    <link rel="stylesheet" href="{{ asset('assets/global/css/all.min.css') }}">
    @stack('css-link')
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/app.css') }}">
    @stack('css')
</head>

<body>
    @include('admin.includes.topbar')
    @include('admin.includes.sidebar')
    <!-- Content panel -->
    <div class="content-panel">
        <div class="content-wrapper">
            @include('admin.includes.titlebar')
            @yield('content')
        </div>
    </div>
    <!-- Content panel end -->
    <!-- jQuery library -->
    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <!-- bootstrap js -->
    <script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>
    <!-- bootstrap notify js -->
    <script src="{{ asset('assets/global/js/bootstrap-notify.min.js') }}"></script>
    <!-- bootstrap toggle js -->
    <script src="{{ asset('assets/global/js/bootstrap-toggle.min.js') }}"></script>
    <!-- Smile Scroll -->
    <script src="{{ asset('assets/admin/js/jquery.slimscroll.min.js') }}"></script>
    @stack('js-link')
    {{-- app js --}}
    <script src="{{ asset('assets/admin/js/app.js') }}"></script>
    <script>
        "use strict";
        @if ($errors->any())
            @foreach ($errors->all() as $emsg)
                $.notify("{{ $emsg }}", {
                    type: 'danger',
                    newest_on_top: true,
                });
            @endforeach
        @endif
        @if (session()->has('alert'))
            $.notify("{{ session('alert')[1] }}", {
                type: '{{ session('alert')[0] }}',
                newest_on_top: true,
            });
        @endif
    </script>
    @stack('js')
</body>

</html>
