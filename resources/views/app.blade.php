<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ config('app.name', 'NAPIRIPU') }}</title>
    <script nonce="{{ request()->attributes->get('csp_nonce') }}">
        (function () {
            var path = window.location.pathname || '';
            if (!/^\/(admin|login|register)(\/|$)/.test(path)) {
                try {
                    var theme = localStorage.getItem('napiripu_theme');
                    document.documentElement.setAttribute('data-theme', (theme === 'dark' || theme === 'light') ? theme : 'light');
                } catch (e) {
                    document.documentElement.setAttribute('data-theme', 'light');
                }
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|oswald:400,500,600,700|space-mono:400,700" rel="stylesheet" />
    <script nonce="{{ request()->attributes->get('csp_nonce') }}">
        window.Ziggy = @json(\App\Support\SafeZiggy::forRequest(request()));
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
