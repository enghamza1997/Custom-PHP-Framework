<?php
namespace App\Core\Console;

final class Console
{
    public function handle(array $argv): void
    {
        $command = $argv[1] ?? 'help';

        $map = [
            'help' => Commands\HelpCommand::class,
            'migrate' => Commands\MigrateCommand::class,
            'migrate:rollback' => Commands\RollbackCommand::class,
            'make:migration' => Commands\MakeMigrationCommand::class,
            'db:seed' => Commands\SeedCommand::class,
            'make:seeder' => Commands\MakeSeederCommand::class,
        ];

        if (!isset($map[$command])) {
            echo "Unknown command: {$command}\n\n";
            $command = 'help';
        }

        $handler = new $map[$command]();
        $handler->run(array_slice($argv, 2));
    }
}
