<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Aportacion;
use App\Models\User;

echo "Vaciando colecciones...\n";
Aportacion::truncate();
echo "Aportaciones vaciadas.\n";
User::where('role', 'user')->delete();
echo "Usuarios (rol user) eliminados.\n";

echo "Estado final:\n";
echo "Aportaciones: " . Aportacion::count() . "\n";
echo "Usuarios: " . User::count() . "\n";
