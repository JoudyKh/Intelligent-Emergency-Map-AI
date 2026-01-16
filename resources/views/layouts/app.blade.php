<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Dynamic Title & Meta -->
    <title>@yield('title', 'Help Map')</title>
    <meta name="description" content="@yield('description', 'Emergency assistance platform powered by AI')" />
    <meta name="keywords" content="@yield('keywords', 'emergency, help, AI, assistance, Syria')" />

    <!-- Favicons -->
    <link rel="icon" type="image/png" href="/logo.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/logo.png" />
    <link rel="shortcut icon" href="/logo.png" />
    <link rel="logo" sizes="180x180" href="{{ asset('logo.png') }}" />
    <link rel="manifest" href="/site.webmanifest" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Preload Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-gray-50 text-gray-900 antialiased scroll-smooth">
    <!-- Header -->
    <x-header />

    <!-- Main Content -->
    <main class="flex flex-col gap-20  scroll-smooth">
        @yield('content')
    </main>

</body>
</html>
