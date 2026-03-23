<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Aportacion;
use App\Models\User;

echo "Total: " . Aportacion::count() . "\n";
echo "Nueva: " . Aportacion::whereNull('articulo')->whereNull('eje_tematico')->count() . "\n";
echo "Articulo: " . Aportacion::whereNotNull('articulo')->whereNull('eje_tematico')->count() . "\n";
echo "Tematica: " . Aportacion::whereNotNull('eje_tematico')->count() . "\n";
echo "Usuarios (rol user): " . User::where('role', 'user')->count() . "\n";
