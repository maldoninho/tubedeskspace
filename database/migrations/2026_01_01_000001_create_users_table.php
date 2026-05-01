<?php
declare(strict_types=1);

use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Database\Migration;

return new class implements Migration {
    public function up(): void {
        Connection::query("
            CREATE TABLE IF NOT EXISTS users (
                id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name          VARCHAR(100) NOT NULL,
                email         VARCHAR(150) NOT NULL UNIQUE,
                password      VARCHAR(255) NOT NULL,
                role          ENUM('admin','user') NOT NULL DEFAULT 'user',
                active        TINYINT(1) NOT NULL DEFAULT 1,
                last_login_at DATETIME NULL,
                created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at    DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                INDEX idx_active (active)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }
    public function down(): void {
        Connection::query("DROP TABLE IF EXISTS users");
    }
};
