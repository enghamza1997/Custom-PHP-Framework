<?php

use App\Core\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(\PDO $pdo): void
    {
        // call other seeders here
        $this->call(UsersSeeder::class, $pdo);
    }
}
