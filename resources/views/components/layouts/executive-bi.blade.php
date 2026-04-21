@props([
    'title' => 'Executive BI Platform',
    'pageTitle' => 'Executive Dashboard',
    'active' => 'dashboard',
])

@php
    $user = auth()->user();
    $avatar = $user ? strtoupper(substr($user->name, 0, 1)) : 'E';

    $navigationItems = [
        ['id' => 'dashboard', 'label' => 'Dashboard', 'route' => route('executive.dashboard')],
        ['id' => 'reporting', 'label' => 'Reporting', 'route' => route('executive.governance')],
        ['id' => 'forecasting', 'label' => 'Forecasting', 'route' => route('executive.forecasting')],
        ['id' => 'analytics', 'label' => 'Analytics', 'route' => route('executive.analytics')],
        ['id' => 'ml-ops', 'label' => 'ML / AI Ops', 'route' => route('executive.forecast-drill-down')],
    ];

    $showAdminItem = $user && $user->hasAnyRole(['superadmin', 'admin']);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <title>{{ $title }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="executive-body">
        <div class="executive-frame">
            <aside class="executive-sidebar">
                <div>
                    <div class="executive-branding">
                        <img src="{{ asset('images/kaduna-electric-logo.png') }}" alt="Kaduna Electric logo" class="executive-brand-logo">
                        <div>
                            <p class="executive-brand-subtitle">Executive BI</p>
                            <h1 class="executive-brand-title">Kaduna Electric</h1>
                        </div>
                    </div>

                    <div class="executive-divider"></div>

                    <nav class="executive-nav" aria-label="Primary">
                        @foreach ($navigationItems as $item)
                            @php
                                $isActive = $active === $item['id'];
                            @endphp
                            <a href="{{ $item['route'] }}" class="executive-nav-item {{ $isActive ? 'is-active' : '' }}">
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    @if ($showAdminItem)
                        <div class="executive-divider"></div>

                        <nav class="executive-nav" aria-label="Administrative">
                            <a href="{{ route('admin.attestations') }}" class="executive-nav-item {{ $active === 'admin' ? 'is-active' : '' }}">
                                <span>Admin</span>
                            </a>
                        </nav>
                    @endif
                </div>

                <div class="executive-sidebar-footer">
                    <p>Production-grade utility intelligence</p>
                </div>
            </aside>

            <div class="executive-main-panel">
                <header class="executive-topbar">
                    <h2 class="executive-page-title">{{ $pageTitle }}</h2>
                    <div class="executive-toolbar">
                        <button type="button" class="executive-pill">Jan 2025 - Dec 2025</button>
                        <button type="button" class="executive-pill">All Regions</button>
                        <div class="executive-avatar">{{ $avatar }}</div>
                        <span class="executive-role-badge">Executive</span>
                    </div>
                </header>

                <div class="executive-mobile-nav">
                    @foreach ($navigationItems as $item)
                        @php
                            $isActive = $active === $item['id'];
                        @endphp
                        <a href="{{ $item['route'] }}" class="executive-mobile-item {{ $isActive ? 'is-active' : '' }}">{{ $item['label'] }}</a>
                    @endforeach
                </div>

                <main class="executive-content">
                    <div class="executive-content-inner">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>

