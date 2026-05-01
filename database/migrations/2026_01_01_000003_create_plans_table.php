<?php
declare(strict_types=1);

use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Database\Migration;

return new class implements Migration {
    public function up(): void {
        Connection::query("
            CREATE TABLE IF NOT EXISTS plans (
                id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name       VARCHAR(80) NOT NULL,
                credits    INT UNSIGNED NOT NULL DEFAULT 0,
                price_brl  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                active     TINYINT(1) NOT NULL DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        Connection::query("INSERT IGNORE INTO plans (name, credits, price_brl) VALUES
            ('Free', 100, 0.00),
            ('Starter', 500, 29.90),
            ('Pro', 2000, 79.90),
            ('Unlimited', 99999, 149.90)
        ");
    }
    public function down(): void {
        Connection::query("DROP TABLE IF EXISTS plans");
    }
};
