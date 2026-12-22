@php
    $websiteSetting = \App\Models\WebsiteSetting::first();
@endphp
<!DOCTYPE html>
<html lang="id" class="h-100">

<head>
    <meta charset="utf-8" />
    <title>Login | {{ $websiteSetting?->name ?? config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" href="{{ $websiteSetting?->favicon
    ? \Illuminate\Support\Facades\Storage::url($websiteSetting->favicon)
    : asset('assets/images/favicon.ico') }}">

    <link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet">

    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body class="h-100">

    <div class="d-flex flex-column h-100 p-3">
        <div class="d-flex flex-column flex-grow-1">

            <div class="row h-100">

                {{-- FORM LOGIN --}}
                <div class="col-xxl-7">
                    <div class="row justify-content-center h-100">
                        <div class="col-lg-6 py-lg-5">

                            <div class="d-flex flex-column h-100 justify-content-center">

                                {{-- Logo --}}
                                <div class="auth-logo mb-4">
                                    <a href="{{ route('login') }}" class="logo-dark">
                                        @if ($websiteSetting?->website_logo)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($websiteSetting->website_logo) }}"
                                                style="height: 100px; max-width: 300px; width: auto; object-fit: contain;"
                                                alt="{{ $websiteSetting->name }}">
                                        @else
                                            <img src="{{ asset('assets/images/logo-dark.png') }}"
                                                style="height: 100px; max-width: 300px; width: auto; object-fit: contain;"
                                                alt="Logo">
                                        @endif
                                    </a>

                                    <a href="{{ route('login') }}" class="logo-light">
                                        @if ($websiteSetting?->website_logo)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($websiteSetting->website_logo) }}"
                                                style="height: 100px; max-width: 300px; width: auto; object-fit: contain;"
                                                alt="{{ $websiteSetting->name }}">
                                        @else
                                            <img src="{{ asset('assets/images/logo-light.png') }}"
                                                style="height: 100px; max-width: 300px; width: auto; object-fit: contain;"
                                                alt="Logo">
                                        @endif
                                    </a>
                                </div>

                                <h2 class="fw-bold fs-24">Selamat Datang</h2>

                                <p class="text-muted mt-1 mb-4">
                                    Silakan login menggunakan email dan password
                                    untuk mengakses {{ $websiteSetting?->name ?? config('app.name') }}.
                                </p>

                                {{-- Session Status --}}
                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                {{-- Validation Error --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="mb-4">

                                    <form method="POST" action="{{ route('login') }}" class="authentication-form">

                                        @csrf

                                        {{-- Email --}}
                                        <div class="mb-3">
                                            <label class="form-label" for="email">
                                                Email
                                            </label>

                                            <input type="email" id="email" name="email" class="form-control"
                                                value="{{ old('email') }}" placeholder="Masukkan email" required
                                                autofocus autocomplete="username">
                                        </div>

                                        {{-- Password --}}
                                        <div class="mb-3">
                                            <label class="form-label" for="password">
                                                Password
                                            </label>

                                            <input type="password" id="password" name="password" class="form-control"
                                                placeholder="Masukkan password" required
                                                autocomplete="current-password">
                                        </div>

                                        {{-- Remember Me --}}
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="remember"
                                                    name="remember">

                                                <label class="form-check-label" for="remember">
                                                    Ingat Saya
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Login Button --}}
                                        <div class="mb-1 text-center d-grid">
                                            <button class="btn btn-primary" type="submit">
                                                <iconify-icon icon="solar:login-3-bold" class="me-1">
                                                </iconify-icon>
                                                Login
                                            </button>
                                        </div>

                                    </form>

                                </div>

                                <p class="text-muted text-center mt-3">
                                    &copy; {{ date('Y') }}
                                    {{ $websiteSetting?->name ?? config('app.name') }}.
                                    All rights reserved.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- IMAGE SIDE --}}
                <div class="col-xxl-5 d-none d-xxl-flex">
                    <div class="card h-100 mb-0 overflow-hidden">
                        <div class="d-flex flex-column h-100">
                            <img src="{{ asset('assets/images/small/ard-karoseri.png') }}" alt="Karoseri"
                                class="w-100 h-100" style="object-fit: cover;">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/vendor.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

</body>

</html>