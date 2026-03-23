<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Aportacion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CleanupLargeDataCommand extends Command
{
    protected $signature = 'db:cleanup-large';
    protected $description = 'Ajusta la base de datos exactamente a 250,000 registros con las proporciones solicitadas';

    public function handle()
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(0);

        $this->info("Conexión: " . config('database.default'));
        $this->info("Database: " . config('database.connections.mongodb.database'));
        $this->info("URI: " . config('database.connections.mongodb.dsn'));
        $this->info("Usando colección: " . (new Aportacion)->getTable());

        $this->info("Total en aportacions: " . Aportacion::count());
        $this->info("Nueva: " . Aportacion::where(function($q) {
            $q->whereNull('articulo')->orWhere('articulo', '');
        })->where(function($q) {
            $q->whereNull('eje_tematico')->orWhere('eje_tematico', '');
        })->count());

        $targets = [
            'nueva' => 105000,
            'articulo' => 85000,
            'tematico' => 60000
        ];

        $this->info("Iniciando limpieza de datos...");

        foreach ($targets as $type => $goal) {
            $query = Aportacion::query();
            if ($type === 'nueva') {
                $query->where(function($q) {
                    $q->whereNull('articulo')->orWhere('articulo', '');
                })->where(function($q) {
                    $q->whereNull('eje_tematico')->orWhere('eje_tematico', '');
                });
            } elseif ($type === 'articulo') {
                $query->where(function($q) {
                    $q->whereNotNull('articulo')->where('articulo', '!=', '');
                })->where(function($q) {
                    $q->whereNull('eje_tematico')->orWhere('eje_tematico', '');
                });
            } else {
                $query->whereNotNull('eje_tematico')->where('eje_tematico', '!=', '');
            }

            $current = (clone $query)->count();
            $toDelete = $current - $goal;

            if ($toDelete > 0) {
                $this->info("Eliminando $toDelete registros excedentes de tipo '$type'...");
                
                // Eliminamos en bloques para evitar problemas de memoria
                $deletedCount = 0;
                while ($deletedCount < $toDelete) {
                    $limit = min(5000, $toDelete - $deletedCount);
                    // Usar el modelo con query builder estándar de Laravel-MongoDB
                    $ids = Aportacion::where(function($q) use ($type) {
                                 if ($type === 'nueva') {
                                     $q->whereNull('articulo')->orWhere('articulo', '');
                                 } elseif ($type === 'articulo') {
                                     $q->whereNotNull('articulo')->where('articulo', '!=', '');
                                 }
                             })
                             ->where(function($q) use ($type) {
                                 if ($type === 'nueva' || $type === 'articulo') {
                                     $q->whereNull('eje_tematico')->orWhere('eje_tematico', '');
                                 } else {
                                     $q->whereNotNull('eje_tematico')->where('eje_tematico', '!=', '');
                                 }
                             })
                             ->limit($limit)
                             ->get(); // Obtener los modelos completos

                    if ($ids->isEmpty()) break;

                    $deleted = 0;
                    foreach ($ids as $model) {
                        if ($model->delete()) {
                            $deleted++;
                        }
                    }
                    $deletedCount += $deleted;
                    $this->info("Eliminados $deletedCount / $toDelete...");
                }
            } else {
                $this->info("Tipo '$type' ya tiene $current registros (Meta: $goal).");
            }
        }

        $this->info("Limpieza de aportaciones finalizada.");

        // Sincronizar usuarios: Eliminar usuarios que no tienen aportaciones
        $this->info("Sincronizando usuarios (eliminando huérfanos)...");
        
        $totalUsers = User::where('role', 'user')->count();
        $this->info("Usuarios actuales (rol 'user'): $totalUsers");

        // Esta operación puede ser pesada en MongoDB si no hay índices. 
        // Vamos a obtener todos los user_id de aportacions y borrar los que no estén ahí.
        $validUserIds = Aportacion::pluck('user_id')->unique()->toArray();
        $this->info("Usuarios válidos encontrados: " . count($validUserIds));

        // Borrar usuarios que no están en la lista de IDs válidos y que son de rol 'user'
        $deletedUsers = User::where('role', 'user')
                            ->whereNotIn('_id', $validUserIds)
                            ->delete();

        $this->info("Usuarios eliminados: $deletedUsers");
        
        $this->info("Estado final:");
        $this->info("- Aportaciones: " . Aportacion::count());
        $this->info("- Usuarios: " . User::count());
    }
}
