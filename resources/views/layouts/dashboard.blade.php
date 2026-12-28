@php
    $currentUser = auth()->user();
    $isPenyalur = $currentUser && $currentUser->isPenyalur();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard - ' . config('app.name', 'LinggaAir'))</title>

    @include('layouts.partials.head-assets')

    <style>
        body {
            background: #F8FAFC;
            color: #101828;
            font-size: 0.875rem;
            line-height: 1.5;
        }
        .dashboard-main { display: flex; min-width: 0; flex-direction: column; }
        .dashboard-page-heading {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 20px 24px 0;
        }
        .dashboard-page-heading h1 {
            margin: 0;
            color: #101828;
            font-size: 1.375rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.25;
        }
        .dashboard-page-heading p {
            margin: 4px 0 0;
            color: #667085;
            font-size: 0.8125rem;
        }
        .dashboard-content {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            padding: 18px 24px 36px;
        }
        @media (max-width: 768px) {
            .dashboard-page-heading { padding: 16px 16px 0; }
            .dashboard-page-heading h1 { font-size: 1.25rem; }
            .dashboard-content { padding: 16px 16px 32px; }
            .has-mobile-bottom-nav .dashboard-content { padding-bottom: 84px; }
        }
    </style>
    @include('layouts.sidebar-styles')
    @stack('styles')
</head>
<body class="{{ $isPenyalur ? 'has-mobile-bottom-nav' : '' }}">
    <div class="dashboard-app role-sidebar-shell" id="dashboard-app">
        @include('layouts.sidebar')

        <div class="dashboard-main">
            @php
                $pageHeaderContent = trim($__env->yieldContent('page-header'));
                $mainContent = $__env->yieldContent('content');
                $contentAlreadyHasH1 = (bool) preg_match('/<h1[\s>]/i', $mainContent);
            @endphp

            @if ($pageHeaderContent !== '')
                <div class="dashboard-page-heading">
                    {!! $pageHeaderContent !!}
                </div>
            @elseif (!$contentAlreadyHasH1 && trim($__env->yieldContent('page-title')) !== '')
                <div class="dashboard-page-heading">
                    <h1>@yield('page-title')</h1>
                    @hasSection('page-subtitle')
                        <p>@yield('page-subtitle')</p>
                    @endif
                </div>
            @endif

            <main class="dashboard-content space-y-5">
                <x-flash-alert :show-validation="false" />

                {!! $mainContent !!}
            </main>
        </div>
    </div>

    @if ($isPenyalur)
        @include('penyalur.components.mobile-nav')
    @endif

    @stack('scripts')
</body>
</html>
