<?php
declare(strict_types=1);

namespace TubeDeskSpace\Infrastructure\Database;

final class Migrator
{
    public function __construct(private string $migrationsPath) {}

    public function ensureTable(): void
    {
        Connection::query("
            CREATE TABLE IF NOT EXISTS migrations (
                id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                migration    VARCHAR(255) NOT NULL UNIQUE,
                batch        INT NOT NULL DEFAULT 1,
                executed_at  DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    public function files(): array
    {
        $files = glob($this->migrationsPath . '/*.php') ?: [];
        sort($files);
        return $files;
    }

    public function ran(): array
    {
        return array_column(Connection::fetchAll('SELECT migration FROM migrations'), 'migration');
    }

    public function nextBatch(): int
    {
        $r = Connection::fetch('SELECT MAX(batch) AS b FROM migrations');
        return (int)($r['b'] ?? 0) + 1;
    }

    public function run(): int
    {
        $this->ensureTable();
        $ran   = $this->ran();
        $batch = $this->nextBatch();
        $count = 0;

        foreach ($this->files() as $file) {
            $name = basename($file, '.php');
            if (in_array($name, $ran, true)) continue;
            $migration = require $file;
            echo "  Executando: {$name}\n";
            $migration->up();
            Connection::insert('INSERT INTO migrations (migration, batch) VALUES (?, ?)', [$name, $batch]);
            $count++;
        }
        return $count;
    }

    public function rollback(int $steps = 1): int
    {
        $this->ensureTable();
        $batch = (int)(Connection::fetch('SELECT MAX(batch) AS b FROM migrations')['b'] ?? 0);
        if ($batch === 0) return 0;

        $target = max(1, $batch - $steps + 1);
        $rows   = Connection::fetchAll(
            'SELECT migration FROM migrations WHERE batch >= ? ORDER BY id DESC',
            [$target]
        );
        $count = 0;
        foreach ($rows as $row) {
            $file = $this->migrationsPath . '/' . $row['migration'] . '.php';
            if (!is_file($file)) continue;
            $migration = require $file;
            echo "  Revertendo: {$row['migration']}\n";
            $migration->down();
            Connection::execute('DELETE FROM migrations WHERE migration = ?', [$row['migration']]);
            $count++;
        }
        return $count;
    }

    public function fresh(): int
    {
        Connection::query('SET FOREIGN_KEY_CHECKS = 0');
        foreach (Connection::fetchAll('SHOW TABLES') as $row) {
            $table = reset($row);
            Connection::query("DROP TABLE IF EXISTS `{$table}`");
            echo "  DROP: {$table}\n";
        }
        Connection::query('SET FOREIGN_KEY_CHECKS = 1');
        return $this->run();
    }

    public function status(): array
    {
        $this->ensureTable();
        $ran  = array_column(
            Connection::fetchAll('SELECT migration, batch, executed_at FROM migrations'),
            null, 'migration'
        );
        $out = [];
        foreach ($this->files() as $file) {
            $name  = basename($file, '.php');
            $out[] = [
                'name'        => $name,
                'ran'         => isset($ran[$name]),
                'batch'       => $ran[$name]['batch']       ?? null,
                'executed_at' => $ran[$name]['executed_at'] ?? null,
            ];
        }
        return $out;
    }
}
