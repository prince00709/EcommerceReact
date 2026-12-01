<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $appUrl = rtrim((string) config('app.url'), '/');
        $basename = rtrim((string) (parse_url($appUrl, PHP_URL_PATH) ?: ''), '/');
        if ($basename === '' || $basename === '/') {
            $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
            $basename = rtrim(str_replace('/index.php', '', $script), '/');
        }
        if ($basename === '/') {
            $basename = '';
        }
    @endphp
    <meta name="app-url" content="{{ $appUrl }}">
    <meta name="app-basename" content="{{ $basename }}">
    <title>{{ get_setting('website_name', config('app.name', 'Ecommerce')) }}</title>

    @php
        $favicon = uploaded_asset(get_setting('site_icon'));
    @endphp
    @if ($favicon)
        <link rel="icon" href="{{ $favicon }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,500;0,6..96,600;1,6..96,400;1,6..96,500;1,6..96,600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Great+Vibes&family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Manrope:wght@500;600;700;800&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Same design system as Blade admin / storefront --}}
    <link rel="stylesheet" href="{{ static_asset('assets/css/vendors.css') }}">
    <link rel="stylesheet" href="{{ static_asset('assets/css/aiz-core.css') }}">
    <link rel="stylesheet" href="{{ static_asset('assets/css/custom-style.css') }}">

    <style>
        :root {
            --blue: #3390f3;
            --hov-blue: #1f6dc2;
            --soft-blue: #f1fafd;
            --primary: #009ef7;
            --hov-primary: #008cdd;
            --soft-primary: #f1fafd;
            --secondary: #a1a5b3;
            --soft-secondary: rgba(143, 151, 171, 0.15);
            --success: #19c553;
            --hov-success: #16a846;
            --soft-success: #e6fff3;
            --info: #8f60ee;
            --hov-info: #714cbd;
            --soft-info: #f4effe;
            --warning: #ffc700;
            --soft-warning: #fff9e3;
            --danger: #F0416C;
            --soft-danger: #fff4f8;
            --dark: #232734;
            --soft-dark: #1b2133;
        }
        body {
            font-size: 13px;
            font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;
            background: #f2f3f8;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
        }
        .aiz-sidebar,
        .aiz-side-nav-list,
        .aiz-side-nav-text,
        .aiz-topbar,
        .staff-page,
        .page-hero,
        .sys-panel,
        .btn,
        .form-control,
        .table {
            font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;
        }
        .page-title,
        .aiz-side-nav-text,
        .staff-stat-value,
        .sys-panel-head h3 {
            font-family: 'Manrope', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.02em;
        }
        .aiz-sidebar-wrap,
        .aiz-sidebar,
        .asn-shell,
        .asn-sidebar,
        .asn-brand {
            background: #f4f6f9 !important;
        }
        .aiz-sidebar,
        .aiz-sidebar.c-scrollbar,
        .aiz-sidebar-wrap,
        .aiz-side-nav-wrap,
        .asn-sidebar,
        .asn-body {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        .aiz-sidebar::-webkit-scrollbar,
        .aiz-sidebar.c-scrollbar::-webkit-scrollbar,
        .aiz-sidebar-wrap::-webkit-scrollbar,
        .aiz-side-nav-wrap::-webkit-scrollbar,
        .asn-sidebar::-webkit-scrollbar,
        .asn-body::-webkit-scrollbar {
            width: 0 !important;
            height: 0 !important;
            display: none !important;
        }
        .aiz-side-nav-logo-wrap > a,
        .asn-brand-link {
            display: flex !important;
            justify-content: center;
            align-items: center;
            text-align: center !important;
        }
        .aiz-side-nav-logo-wrap {
            height: 64px !important;
            min-height: 64px !important;
            max-height: 64px !important;
            padding: 0.35rem 0.85rem !important;
        }
        .aiz-side-nav-logo-wrap img,
        .asn-brand-logo {
            margin: 0 auto;
            height: 48px;
            max-height: 48px !important;
        }
        #root {
            min-height: 100vh;
        }
    </style>

    @viteReactRefresh
    @vite(['resources/js/app.jsx'])
</head>
<body class="text-left">
    <div id="root"></div>
</body>
</html>
