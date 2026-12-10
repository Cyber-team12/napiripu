<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ config('app.name', 'NAPIRIPU') }}</title>
    <script>
    (function() {
        var p = window.location.pathname || '';
        if (!/^\/(admin|login|register)(\/|$)/.test(p)) {
            try {
                var t = localStorage.getItem('napiripu_theme');
                document.documentElement.setAttribute('data-theme', (t === 'dark' || t === 'light') ? t : 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        }
    })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|oswald:400,500,600,700|space-mono:400,700" rel="stylesheet" />
    @routes
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased">
    @inertia
</body>
</html>
