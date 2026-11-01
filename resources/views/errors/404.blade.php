<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>404 - Halaman Tidak Ditemukan | CV. ANVI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Halaman yang Anda cari tidak ditemukan." />

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">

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
                                <img src="{{ asset('assets/images/404-error.png') }}" alt="404 Not Found"
                                    class="img-fluid my-3">
                            </div>

                            <h2 class="fw-bold text-center lh-base">
                                Oops! Halaman Tidak Ditemukan
                            </h2>

                            <p class="text-muted text-center mt-1 mb-4">
                                Maaf, halaman yang Anda cari tidak dapat ditemukan.
                                Mungkin halaman telah dipindahkan, dihapus,
                                atau alamat yang Anda masukkan salah.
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
                            <img src="{{ asset('assets/images/small/img-10.jpg') }}" alt="Page Not Found"
                                class="w-100 h-100">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/vendor.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

</body>

</html>