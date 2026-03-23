<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Aportacion;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SeedLargeDataCommand extends Command
{
    protected $signature = 'db:seed-large';
    protected $description = 'Genera exactamente 250,000 aportaciones y usuarios asociados';

    public function handle()
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(0);

        $this->info("Conexión: " . config('database.default'));
        $this->info("Database: " . config('database.connections.mongodb.database'));

        $totalGoal = 250000;
        $batchSize = 1000; // Reducido para mayor estabilidad en Atlas

        $targets = [
            'nueva' => 105000,
            'articulo' => 85000,
            'tematico' => 60000
        ];

        $this->info("--- INICIANDO GENERACIÓN DE 250,000 REGISTROS ---");
        
        // Verificación inicial: Si ya hay datos, abortar para no duplicar
        try {
            $existing = Aportacion::count();
            $this->info("Conteo actual: $existing");
        } catch (\Exception $e) {
            $this->error("Error conectando: " . $e->getMessage());
            return;
        }

        if ($existing > 0) {
            $this->error("La colección ya tiene $existing registros. Abortando para evitar duplicados.");
            return;
        }

        $sectores = ['Alumnado', 'Profesorado', 'Administrativo'];
        $dominios = ['alumno.uaemex.mx', 'profesor.uaemex.mx', 'uaemex.mx'];
        $ejes = ['Derechos Humanos', 'Autonomía', 'Gobierno', 'Academia'];

        $bar = $this->output->createProgressBar($totalGoal);
        $bar->start();

        foreach ($targets as $type => $goal) {
            $this->info("\nGenerando $goal para tipo: $type");
            
            for ($i = 0; $i < $goal; $i += $batchSize) {
                $batchA = [];
                $batchU = [];
                $currentBatchSize = min($batchSize, $goal - $i);

                for ($j = 0; $j < $currentBatchSize; $j++) {
                    $uId = (string) Str::uuid();
                    $domain = $dominios[array_rand($dominios)];
                    $email = "user." . Str::random(12) . "@" . $domain;
                    $sector = $sectores[array_rand($sectores)];
                    $genero = rand(0, 1) ? 'Masculino' : 'Femenino';
                    $createdAt = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

                    $batchU[] = [
                        '_id' => $uId,
                        'name' => "Usuario Prueba",
                        'email' => $email,
                        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
                        'sector' => $sector,
                        'genero' => $genero,
                        'role' => 'user',
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];

                    $batchA[] = [
                        'user_id' => $uId,
                        'user_name' => "Usuario Prueba",
                        'user_email' => $email,
                        'sector' => $sector,
                        'genero' => $genero,
                        'tipo_solicitud' => ($type === 'articulo') ? (rand(0, 1) ? 'modificacion' : 'derogacion') : 'nueva',
                        'articulo' => ($type === 'articulo') ? (string)rand(1, 46) : null,
                        'eje_tematico' => ($type === 'tematico') ? $ejes[array_rand($ejes)] : null,
                        'propuesta' => "Aportación masiva UAEMéx tipo {$type}.",
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];
                }

                User::insert($batchU);
                Aportacion::insert($batchA);
                $bar->advance($currentBatchSize);
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info("--- GENERACIÓN FINALIZADA ---");
        $this->info("Aportaciones: " . Aportacion::count());
        $this->info("Usuarios (rol user): " . User::where('role', 'user')->count());
    }
}
