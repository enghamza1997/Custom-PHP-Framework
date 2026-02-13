<?php
namespace App\Core\Database;

use App\Core\DB;
use App\Core\Logger;
use PDO;

final class Migrator
{
    private string $migrationsPath;

    public function __construct(string $migrationsPath)
    {
        $this->migrationsPath = rtrim($migrationsPath, '/\\');
    }

    public function ensureMigrationsTable(): void
    {
        $pdo = DB::pdo();
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL UNIQUE,
                batch INT NOT NULL,
                ran_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    }

    public function migrate(): void
    {
        $this->ensureMigrationsTable();

        $pdo = DB::pdo();
        $batch = $this->getNextBatchNumber($pdo);

        $files = glob($this->migrationsPath . '/*.php') ?: [];
        sort($files);

        $ran = $this->getRanMigrations($pdo);

        $toRun = [];
        foreach ($files as $file) {
            $name = basename($file);
            if (!isset($ran[$name])) $toRun[] = $file;
        }

        if (!$toRun) {
            echo "Nothing to migrate.\n";
            return;
        }

        foreach ($toRun as $file) {
            $name = basename($file);
            echo "Migrating: {$name} ... ";

            $migration = require $file;

            if (!is_object($migration) || !method_exists($migration, 'up')) {
                echo "FAILED (invalid migration file)\n";
                continue;
            }

            $pdo->beginTransaction();
            try {
                $migration->up($pdo);
                $stmt = $pdo->prepare("INSERT INTO migrations (migration, batch) VALUES (?, ?)");
                $stmt->execute([$name, $batch]);
                $pdo->commit();
                echo "DONE\n";
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                Logger::error("Migration failed: {$name}", ['error' => $e->getMessage()]);
                echo "FAILED\n";
                throw $e;
            }
        }
    }

    public function rollback(): void
    {
        $this->ensureMigrationsTable();

        $pdo = DB::pdo();
        $batch = $this->getLastBatchNumber($pdo);

        if ($batch === null) {
            echo "Nothing to rollback.\n";
            return;
        }

        $stmt = $pdo->prepare("SELECT migration FROM migrations WHERE batch = ? ORDER BY id DESC");
        $stmt->execute([$batch]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) {
            echo "Nothing to rollback.\n";
            return;
        }

        foreach ($rows as $row) {
            $name = $row['migration'];
            $file = $this->migrationsPath . '/' . $name;

            echo "Rolling back: {$name} ... ";

            if (!is_file($file)) {
                echo "SKIPPED (file missing)\n";
                $pdo->prepare("DELETE FROM migrations WHERE migration = ?")->execute([$name]);
                continue;
            }

            $migration = require $file;

            if (!is_object($migration) || !method_exists($migration, 'down')) {
                echo "FAILED (invalid migration)\n";
                continue;
            }

            $pdo->beginTransaction();
            try {
                $migration->down($pdo);
                $pdo->prepare("DELETE FROM migrations WHERE migration = ?")->execute([$name]);
                $pdo->commit();
                echo "DONE\n";
            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                Logger::error("Rollback failed: {$name}", ['error' => $e->getMessage()]);
                echo "FAILED\n";
                throw $e;
            }
        }
    }

    private function getRanMigrations(PDO $pdo): array
    {
        $rows = $pdo->query("SELECT migration FROM migrations")->fetchAll(PDO::FETCH_ASSOC);
        $map = [];
        foreach ($rows as $r) $map[$r['migration']] = true;
        return $map;
    }

    private function getNextBatchNumber(PDO $pdo): int
    {
        $last = $this->getLastBatchNumber($pdo);
        return ($last ?? 0) + 1;
    }

    private function getLastBatchNumber(PDO $pdo): ?int
    {
        $row = $pdo->query("SELECT MAX(batch) AS b FROM migrations")->fetch(PDO::FETCH_ASSOC);
        $b = $row['b'] ?? null;
        return $b === null ? null : (int)$b;
    }
}
