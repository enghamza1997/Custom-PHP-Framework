<?php
namespace App\Core\Database;

use App\Core\DB;
use PDO;

abstract class Seeder
{
    abstract public function run(PDO $pdo): void;

    public function call(string $seederClass, PDO $pdo): void
    {
        $seeder = new $seederClass();
        if (!$seeder instanceof Seeder) {
            throw new \RuntimeException("Seeder must extend Seeder: {$seederClass}");
        }
        $seeder->run($pdo);
    }

    protected function pdo(): PDO
    {
        return DB::pdo();
    }
}
