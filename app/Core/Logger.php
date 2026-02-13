<?php
namespace App\Core;

final class Logger
{
    private static string $file;

    public static function init(string $file): void
    {
        self::$file = $file;
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
    }

    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    private static function write(string $level, string $message, array $context): void
    {
        $time = date('Y-m-d H:i:s');
        $line = "[$time][$level] $message";
        if (!empty($context)) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }
        $line .= PHP_EOL;
        @file_put_contents(self::$file, $line, FILE_APPEND);
    }
}
