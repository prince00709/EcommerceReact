<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ config('app.url') }}">
    <meta name="app-basename" content="{{ rtrim(parse_url(config('app.url'), PHP_URL_PATH) ?: '', '/') }}">
    <title>{{ get_setting('website_name', config('app.name', 'Ecommerce')) }}</title>

    @php
        $favicon = uploaded_asset(get_setting('site_icon'));
    @endphp
    @if ($favicon)
        <link rel="icon" href="{{ $favicon }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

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
            font-size: 12px;
            font-family: 'Public Sans', sans-serif;
            background: #f2f3f8;
        }
        .aiz-sidebar-wrap,
        .aiz-sidebar {
            background: #090909 !important;
        }
        .aiz-side-nav-logo-wrap {
            background: #090909 !important;
        }
        .aiz-side-nav-logo-wrap:hover {
            background: #111111 !important;
        }
        .aiz-side-nav-logo-wrap > a {
            display: flex !important;
            justify-content: center;
            align-items: center;
            text-align: center !important;
        }
        .aiz-side-nav-logo-wrap img {
            margin: 0 auto;
            max-height: 42px;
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
