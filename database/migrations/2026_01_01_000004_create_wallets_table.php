<?php
declare(strict_types=1);

use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Database\Migration;

return new class implements Migration {
    public function up(): void {
        Connection::query("
            CREATE TABLE IF NOT EXISTS wallets (
                id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                user_id    INT UNSIGNED NOT NULL UNIQUE,
                plan_id    INT UNSIGNED NOT NULL DEFAULT 1,
                balance    INT NOT NULL DEFAULT 0,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (plan_id) REFERENCES plans(id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
    public function down(): void {
        Connection::query("DROP TABLE IF EXISTS wallets");
    }
};
