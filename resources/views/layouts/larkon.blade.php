<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Ardelia Karoseri'))</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">
    <style>
        .topbar .navbar-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
        }

        .topbar .navbar-header>.d-flex:first-child {
            margin-left: 0 !important;
            margin-right: 0 !important;
            flex: 0 0 auto !important;
            justify-content: flex-start !important;
        }

        .topbar .navbar-header>.d-flex:last-child {
            margin-left: 0 !important;
            margin-right: 0 !important;
            flex: 0 0 auto !important;
        }
    </style>

    <script src="{{ asset('assets/js/config.js') }}"></script>

    @stack('styles')
</head>

<body>
    <div class="wrapper">

        {{-- Sidebar Larkon --}}
        @include('layouts.partials.sidebar')

        {{-- Area konten di sebelah kanan sidebar --}}
        <div class="page-content">

            {{-- Topbar --}}
            @include('layouts.partials.topbar')

            {{-- Isi halaman --}}
            <div class="container-fluid">
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('layouts.partials.footer')

        </div>
    </div>

    <script src="{{ asset('assets/js/vendor.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

    @stack('scripts')
</body>

</html>