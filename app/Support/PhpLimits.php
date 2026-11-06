<?php

namespace App\Support;

class PhpLimits
{
    public const APP_MAX_FILE_BYTES = 102400 * 1024;

    public static function bytes(string|false|null $value): int
    {
        if ($value === false || $value === null) {
            return 0;
        }

        $value = trim((string) $value);

        if ($value === '' || $value === '-1') {
            return 0;
        }

        $unit = strtolower(substr($value, -1));
        $number = (float) $value;

        return (int) match ($unit) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }

    public static function format(int $bytes): string
    {
        if ($bytes >= 1024 ** 3) {
            return round($bytes / 1024 ** 3, 2) . ' GB';
        }

        if ($bytes >= 1024 ** 2) {
            return round($bytes / 1024 ** 2, 2) . ' MB';
        }

        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }

    public static function uploadMaxBytes(): int
    {
        return self::bytes(ini_get('upload_max_filesize'));
    }

    public static function postMaxBytes(): int
    {
        return self::bytes(ini_get('post_max_size'));
    }

    public static function maxFileUploads(): int
    {
        return (int) ini_get('max_file_uploads');
    }

    public static function appMaxFileBytes(): int
    {
        return self::APP_MAX_FILE_BYTES;
    }

    public static function effectiveMaxFileBytes(): int
    {
        $uploadMax = self::uploadMaxBytes();

        return $uploadMax > 0
            ? min($uploadMax, self::APP_MAX_FILE_BYTES)
            : self::APP_MAX_FILE_BYTES;
    }

    public static function summary(): array
    {
        return [
            'upload_max_filesize' => ini_get('upload_max_filesize') ?: '0',
            'post_max_size' => ini_get('post_max_size') ?: '0',
            'max_file_uploads' => self::maxFileUploads(),
            'memory_limit' => ini_get('memory_limit') ?: '0',
            'upload_max_bytes' => self::uploadMaxBytes(),
            'post_max_bytes' => self::postMaxBytes(),
            'app_max_bytes' => self::appMaxFileBytes(),
            'effective_max_file_bytes' => self::effectiveMaxFileBytes(),
        ];
    }
}
