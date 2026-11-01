<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>403 - Akses Ditolak | CV. ANVI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Anda tidak memiliki izin untuk mengakses halaman ini." />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Vendor CSS -->
    <link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Theme Config -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body class="vh-100">

    <div class="d-flex flex-column h-100 p-3">
        <div class="d-flex flex-column flex-grow-1">
            <div class="row h-100">

                <div class="col-xxl-7">
                    <div class="row align-items-center justify-content-center h-100">
                        <div class="col-lg-10">

                            <!-- Logo -->
                            <div class="auth-logo mb-3 text-center">
                                <a href="{{ route('dashboard') }}" class="logo-dark">
                                    <img src="{{ asset('assets/images/logo-dark.png') }}" height="24" alt="logo dark">
                                </a>

                                <a href="{{ route('dashboard') }}" class="logo-light">
                                    <img src="{{ asset('assets/images/logo-light.png') }}" height="24" alt="logo light">
                                </a>
                            </div>

                            <!-- Error Image -->
                            <div class="mx-auto text-center">
                                <img src="{{ asset('assets/images/404-error.png') }}" alt="403 Access Denied"
                                    class="img-fluid my-3">
                            </div>

                            <h2 class="fw-bold text-center lh-base">
                                Akses Ditolak!
                            </h2>

                            <p class="text-muted text-center mt-1 mb-4">
                                Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
                                Silakan hubungi Administrator jika Anda merasa seharusnya
                                memiliki akses.
                            </p>

                            <div class="text-center">
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    <i class="ti ti-home me-1"></i>
                                    Kembali ke Dashboard
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="col-xxl-5 d-none d-xxl-flex">
                    <div class="card h-100 mb-0 overflow-hidden">
                        <div class="d-flex flex-column h-100">
                            <img src="{{ asset('assets/images/small/img-10.jpg') }}" alt="Access Denied"
                                class="w-100 h-100">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Vendor Javascript -->
    <script src="{{ asset('assets/js/vendor.js') }}"></script>

    <!-- App Javascript -->
    <script src="{{ asset('assets/js/app.js') }}"></script>

</body>

</html>