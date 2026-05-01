<?php
declare(strict_types=1);

use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Database\Migration;

return new class implements Migration {
    public function up(): void {
        Connection::query("
            CREATE TABLE IF NOT EXISTS modules (
                id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                module_id  VARCHAR(80) NOT NULL UNIQUE,
                status     ENUM('active','inactive','maintenance') NOT NULL DEFAULT 'inactive',
                updated_by INT UNSIGNED NULL,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
    public function down(): void {
        Connection::query("DROP TABLE IF EXISTS modules");
    }
};
