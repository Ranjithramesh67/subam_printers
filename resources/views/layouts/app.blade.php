<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Subam Printers') | Tiruvannamalai</title>
    <meta name="description" content="@yield('meta', 'Premium printing configured exactly your way. Online print store in Tiruvannamalai.')">
    <link rel="icon" href="{{ asset('images/logo-mark.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased">
    @unless($hideChrome ?? false)
        @include('partials.header')
        @include('partials.sidenav')
    @endunless

    <main>
        @yield('content')
    </main>

    @unless($hideChrome ?? false)
        @include('partials.footer')
    @endunless

    @stack('modals')
    @stack('scripts')
</body>
</html>
