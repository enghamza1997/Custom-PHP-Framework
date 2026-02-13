<?php
namespace App\Core\Console\Commands;

use App\Core\Database\Migrator;

final class RollbackCommand
{
    public function run(array $args = []): void
    {
        $migrator = new Migrator(__DIR__ . '/../../../../database/migrations');
        $migrator->rollback();
    }
}
