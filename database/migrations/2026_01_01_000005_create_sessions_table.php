<?php
declare(strict_types=1);

use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Database\Migration;

return new class implements Migration {
    public function up(): void {
        Connection::query("
            CREATE TABLE IF NOT EXISTS sessions (
                id         VARCHAR(128) PRIMARY KEY,
                user_id    INT UNSIGNED NULL,
                ip         VARCHAR(45),
                user_agent VARCHAR(255),
                payload    MEDIUMTEXT,
                last_activity INT UNSIGNED NOT NULL,
                INDEX idx_user (user_id),
                INDEX idx_activity (last_activity)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
    public function down(): void {
        Connection::query("DROP TABLE IF EXISTS sessions");
    }
};
