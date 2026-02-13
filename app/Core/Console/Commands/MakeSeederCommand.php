<?php
namespace App\Core\Console\Commands;

final class MakeSeederCommand
{
    public function run(array $args = []): void
    {
        $name = $args[0] ?? null;
        if (!$name) {
            echo "Usage: php cli/console.php make:seeder UsersSeeder\n";
            return;
        }

        $path = __DIR__ . "/../../../../database/seeders/{$name}.php";

        $template = <<<PHP
<?php

use App\\Core\\Database\\Seeder;

final class {$name} extends Seeder
{
    public function run(\\PDO \$pdo): void
    {
        // \$pdo->prepare("INSERT INTO ...")->execute([...]);
    }
}
PHP;

        if (!is_dir(dirname($path))) mkdir(dirname($path), 0775, true);
        file_put_contents($path, $template);
        echo "Created: database/seeders/{$name}.php\n";
    }
}
