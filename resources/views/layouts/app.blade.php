<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Reforma Ley · UAEMéx')</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body>
    @yield('content')

    <div class="toast" id="toastEl"><div class="toast-dot"></div><span id="toastMsg">Listo</span></div>

    <script>
        let dark = false, toastTimer;
        function toggleTheme() {
            dark = !dark;
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
            const icon = dark ? '☀️' : '🌙';
            ['ti-welcome', 'ti-login', 'ti-app'].forEach(id => { 
                const el = document.getElementById(id); 
                if (el) el.textContent = icon;
            });
        }

        function toggleSidebar() {
            const sb = document.querySelector('.sidebar');
            if (sb) sb.classList.toggle('open');
        }

        function toast(msg) {
            const el = document.getElementById('toastEl');
            document.getElementById('toastMsg').textContent = msg;
            el.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => el.classList.remove('show'), 3000);
        }
    </script>
    @yield('scripts')
</body>
</html>
