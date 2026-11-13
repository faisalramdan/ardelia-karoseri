<div class="main-nav">

    <!-- Sidebar Logo -->
    <div class="logo-box">

        <a href="{{ route('dashboard') }}" class="logo-dark">

            {{-- Logo kecil --}}
            @if ($websiteSetting?->website_logo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($websiteSetting->website_logo) }}"
                    alt="{{ $websiteSetting->name }}" style="max-height: 100px; max-width: 300px; width: auto;">
            @else
                <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Logo">
            @endif

            {{-- Logo besar --}}
            @if ($websiteSetting?->website_logo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($websiteSetting->website_logo) }}" class="logo-lg"
                    alt="{{ $websiteSetting->name }}">
            @else
                <img src="{{ asset('assets/images/logo-dark.png') }}" class="logo-lg" alt="Logo">
            @endif

        </a>

        <a href="{{ route('dashboard') }}" class="logo-light">

            {{-- Logo kecil --}}
            @if ($websiteSetting?->website_logo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($websiteSetting->website_logo) }}"
                    alt="{{ $websiteSetting->name }}" style="max-height: 100px; max-width: 300px; width: auto;">
            @else
                <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Logo">
            @endif

            {{-- Logo besar --}}
            @if ($websiteSetting?->website_logo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($websiteSetting->website_logo) }}" class="logo-lg"
                    alt="{{ $websiteSetting->name }}">
            @else
                <img src="{{ asset('assets/images/logo-light.png') }}" class="logo-lg" alt="Logo">
            @endif

        </a>

    </div>

    <!-- Menu Toggle Button -->
    <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
        <iconify-icon icon="solar:double-alt-arrow-right-bold-duotone" class="button-sm-hover-icon"></iconify-icon>
    </button>

    <div class="scrollbar" data-simplebar>

        <ul class="navbar-nav" id="navbar-nav">

            @foreach ($menus as $menu)

                @php
                    $visibleChildren = $menu->children->filter(function ($submenu) {
                        $module = explode('.', $submenu->url)[0] ?? null;

                        return $module && auth()->user()->can($module . '.view');
                    });
                @endphp

                @if ($menu->children->count() > 0)

                    @if ($visibleChildren->count() > 0)

                        @php
                            $collapseId = 'menu-' . $menu->id;
                        @endphp

                        <li class="nav-item">

                            <a class="nav-link menu-arrow" href="#{{ $collapseId }}" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="{{ $collapseId }}">

                                <span class="nav-icon">
                                    <iconify-icon icon="{{ $menu->icon }}"></iconify-icon>
                                </span>

                                <span class="nav-text">
                                    {{ $menu->name }}
                                </span>

                            </a>

                            <div class="collapse" id="{{ $collapseId }}">

                                <ul class="nav sub-navbar-nav">

                                    @foreach ($visibleChildren as $submenu)

                                        <li class="sub-nav-item">

                                            <a class="sub-nav-link"
                                                href="{{ $submenu->url && Route::has($submenu->url) ? route($submenu->url) : '#' }}">

                                                {{ $submenu->name }}

                                            </a>

                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </li>

                    @endif

                @else

                    @php
                        $module = explode('.', $menu->url)[0] ?? null;
                    @endphp

                    @if ($module && auth()->user()->can($module . '.view'))

                        <li class="nav-item">

                            <a class="nav-link" href="{{ $menu->url && Route::has($menu->url) ? route($menu->url) : '#' }}">

                                <span class="nav-icon">
                                    <iconify-icon icon="{{ $menu->icon }}"></iconify-icon>
                                </span>

                                <span class="nav-text">
                                    {{ $menu->name }}
                                </span>

                            </a>

                        </li>

                    @endif

                @endif

            @endforeach

        </ul>

    </div>
</div>