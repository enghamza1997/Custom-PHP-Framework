<?php

use App\Core\Database\Seeder;

final class UsersSeeder extends Seeder
{
    public function run(\PDO $pdo): void
    {
        $pdo->exec("
            INSERT INTO users (name, email, password)
            VALUES
            ('Admin', 'admin@example.com', '" . password_hash('123456', PASSWORD_BCRYPT) . "')
        ");
    }
}
