<?php
declare(strict_types=1);

namespace TubeDeskSpace\Support;

final class Logger
{
    public const DEBUG = 'debug';
    public const INFO  = 'info';
    public const WARN  = 'warning';
    public const ERROR = 'error';

    public function __construct(
        private string $path,
        private string $channel = 'app',
    ) {}

    public function log(string $level, string $message, array $context = []): void
    {
        $date = date('Y-m-d');
        $file = rtrim($this->path, '/') . "/{$this->channel}-{$date}.log";

        $timestamp = date('Y-m-d H:i:s');
        $ctx       = empty($context) ? '' : ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        $line      = "[{$timestamp}] {$level}: {$message}{$ctx}" . PHP_EOL;

        if (!is_dir(dirname($file))) @mkdir(dirname($file), 0755, true);
        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }

    public function debug(string $m, array $c = []): void { $this->log(self::DEBUG, $m, $c); }
    public function info(string $m,  array $c = []): void { $this->log(self::INFO,  $m, $c); }
    public function warn(string $m,  array $c = []): void { $this->log(self::WARN,  $m, $c); }
    public function error(string $m, array $c = []): void { $this->log(self::ERROR, $m, $c); }
}
