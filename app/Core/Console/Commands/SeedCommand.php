<?php
namespace App\Core\Console\Commands;

use App\Core\DB;

final class SeedCommand
{
    public function run(array $args = []): void
    {
        $class = $args[0] ?? 'DatabaseSeeder';

        $file = __DIR__ . "/../../../../database/seeders/{$class}.php";
        if (!is_file($file)) {
            echo "Seeder file not found: database/seeders/{$class}.php\n";
            return;
        }

        require_once $file;

        if (!class_exists($class)) {
            echo "Seeder class not found inside file: {$class}\n";
            return;
        }

        $pdo = DB::pdo();
        $seeder = new $class();
        $pdo->beginTransaction();
        try {
            $seeder->run($pdo);
            $pdo->commit();
            echo "Seeded: {$class}\n";
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
