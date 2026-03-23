<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$stats = [
    'total' => \App\Models\Aportacion::count(),
    'users' => \App\Models\User::count(),
    'nuevas' => \App\Models\Aportacion::whereNull('articulo')->whereNull('eje_tematico')->count(),
    'articulos' => \App\Models\Aportacion::whereNotNull('articulo')->whereNull('eje_tematico')->count(),
    'tematicas' => \App\Models\Aportacion::whereNotNull('eje_tematico')->count(),
];
echo json_encode($stats, JSON_PRETTY_PRINT) . PHP_EOL;
