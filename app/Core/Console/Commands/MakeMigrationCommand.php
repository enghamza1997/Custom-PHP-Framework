<?php
namespace App\Core\Console\Commands;

final class MakeMigrationCommand
{
    public function run(array $args = []): void
    {
        $name = $args[0] ?? null;
        if (!$name) {
            echo "Usage: php cli/console.php make:migration create_users_table\n";
            return;
        }

        $timestamp = date('Y_m_d_His');
        $fileName = "{$timestamp}_{$name}.php";
        $path = __DIR__ . "/../../../../database/migrations/{$fileName}";

        $template = <<<PHP
<?php
// {$fileName}
return new class {
    public function up(\\PDO \$pdo): void
    {
        // \$pdo->exec("CREATE TABLE ...");
    }

    public function down(\\PDO \$pdo): void
    {
        // \$pdo->exec("DROP TABLE ...");
    }
};
PHP;

        if (!is_dir(dirname($path))) mkdir(dirname($path), 0775, true);
        file_put_contents($path, $template);
        echo "Created: database/migrations/{$fileName}\n";
    }
}
