<body>
    <div class="wrapper">

        @include('layouts.navigation')

        <div class="page-content">

            @include('layouts.topbar')

            <div class="container-fluid">
                @yield('content')
            </div>

            @include('layouts.footer')

        </div>
    </div>

    <script src="{{ asset('assets/js/vendor.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

    @stack('scripts')
</body>