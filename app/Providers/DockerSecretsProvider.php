<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class DockerSecretsProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Si existe _FILE, leer el secreto desde el archivo
        foreach ($_ENV as $key => $value) {
            // Solo intentar leer si la variable termina con "_FILE"
            if (str_ends_with($key, '_FILE')) {
                $realKey = str_replace('_FILE', '', $key);

                // Asegurarse de que el archivo realmente exista antes de leerlo
                if (file_exists($value)) {
                    $secret = trim(file_get_contents($value));
                    config([strtolower(str_replace('_', '.', $realKey)) => $secret]);
                    putenv("$realKey=$secret");
                    
                    // Parche para inyectar correctamente el password en la conexión de BD
                    if ($realKey === 'DB_PASSWORD') {
                        config(['database.connections.mysql.password' => $secret]);
                    }
                }
            }
        }
    }
}