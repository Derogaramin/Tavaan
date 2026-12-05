<?php
declare(strict_types=1);

namespace Tavaan\Cache\Driver;

use Tavaan\Cache\Cache\CacheDriver;

/**
 * درایور حافظهٔ نهانی APCu — اشتراکی بین فرایندها در یک سرور، با TTL بومی.
 *
 * نیازمند اکستنشن apcu و (در CLI) فعال‌بودن apc.enable_cli. سریع و ماندگار
 * بین درخواست‌ها (تا انقضای TTL). مناسب production تک‌سروری.
 */
final class APCuDriver implements CacheDriver
{
    public const VERSION = '0.0.1';

    public function name(): string
    {
        return 'apcu';
    }

    /**
     * آیا APCu در دسترس و فعال است.
     */
    public static function isAvailable(): bool
    {
        return function_exists('apcu_fetch') && apcu_enabled();
    }

    public function get(string $key): mixed
    {
        $success = false;
        $value = apcu_fetch($key, $success);
        return $success ? $value : null;
    }

    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        return apcu_store($key, $value, $ttl ?? 0);
    }

    public function delete(string $key): bool
    {
        return apcu_delete($key);
    }

    public function has(string $key): bool
    {
        return apcu_exists($key);
    }

    public function clear(): bool
    {
        return apcu_clear_cache();
    }
}
