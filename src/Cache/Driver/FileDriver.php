<?php
declare(strict_types=1);

namespace Tavaan\Cache\Driver;

use Tavaan\Cache\Cache\CacheDriver;
use Tavaan\Exception\Io\IoWriteException;

/**
 * درایور حافظهٔ نهانی فایل‌محور — داده بین درخواست‌ها و فرایندها باقی می‌ماند.
 *
 * هر کلید در یک فایل (نام هش‌شده) به‌صورت serialize‌شده با زمان انقضا ذخیره می‌شود.
 * مناسب کش ماندگار در محیط‌های بدون APCu/Redis.
 */
final class FileDriver implements CacheDriver
{
    public const VERSION = '0.0.1';

    public function __construct(
        private readonly string $directory,
    ) {
        if (!is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }
    }

    public function name(): string
    {
        return 'file';
    }

    public function get(string $key): mixed
    {
        $entry = $this->readEntry($key);
        return $entry['value'] ?? null;
    }

    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        $entry = [
            'value' => $value,
            'expires' => $ttl !== null ? time() + $ttl : null,
        ];
        $written = @file_put_contents(
            $this->path($key),
            serialize($entry),
            LOCK_EX,
        );
        if ($written === false) {
            throw new IoWriteException($this->path($key), 'نوشتن کش ناموفق بود');
        }
        return true;
    }

    public function delete(string $key): bool
    {
        $path = $this->path($key);
        if (!is_file($path)) {
            return true;
        }
        return @unlink($path);
    }

    public function has(string $key): bool
    {
        return $this->readEntry($key) !== null;
    }

    public function clear(): bool
    {
        $files = glob($this->directory . '/*.cache') ?: [];
        foreach ($files as $file) {
            @unlink($file);
        }
        return true;
    }

    /**
     * خواندن ورودی معتبر (موجود و منقضی‌نشده) یا null.
     *
     * @return array{value: mixed, expires: ?int}|null
     */
    private function readEntry(string $key): ?array
    {
        $path = $this->path($key);
        if (!is_file($path)) {
            return null;
        }
        $data = @file_get_contents($path);
        if ($data === false) {
            return null;
        }
        $entry = @unserialize($data);
        if (!is_array($entry) || !array_key_exists('value', $entry) || !array_key_exists('expires', $entry)) {
            return null;
        }
        if ($entry['expires'] !== null && $entry['expires'] <= time()) {
            @unlink($path);
            return null;
        }
        return $entry;
    }

    private function path(string $key): string
    {
        return $this->directory . '/' . sha1($key) . '.cache';
    }
}
