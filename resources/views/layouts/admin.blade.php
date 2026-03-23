<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin · Reforma Ley UAEMéx')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">
    @yield('styles')
</head>
<body>
    @yield('content')

    <!-- TOAST -->
    <div class="toast" id="toastEl"><div class="toast-dot"></div><span id="toastMsg">Listo</span></div>

    <script src="{{ asset('js/admin-app.js') }}"></script>
    @yield('scripts')
</body>
</html>
