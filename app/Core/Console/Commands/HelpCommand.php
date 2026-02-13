<?php
namespace App\Core\Console\Commands;

final class HelpCommand
{
    public function run(array $args = []): void
    {
        echo "Mini Console Commands:\n";
        echo "  php cli/console.php migrate\n";
        echo "  php cli/console.php migrate:rollback\n";
        echo "  php cli/console.php make:migration create_users_table\n";
        echo "  php cli/console.php db:seed\n";
        echo "  php cli/console.php make:seeder UsersSeeder\n";
    }
}
