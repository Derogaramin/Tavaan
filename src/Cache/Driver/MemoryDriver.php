<?php
declare(strict_types=1);

namespace Tavaan\Cache\Driver;

use Tavaan\Cache\Cache\CacheDriver;

/**
 * درایور حافظهٔ نهانی درون‌حافظه‌ای — فرایند-محور، با پشتیبانی TTL.
 *
 * سریع‌ترین درایور ولی تنها در طول عمر یک فرایند زنده است (داده بین درخواست‌ها
 * باقی نمی‌ماند). مناسب کش محاسبات پرهزینه در یک درخواست.
 */
final class MemoryDriver implements CacheDriver
{
    public const VERSION = '0.0.1';

    /** @var array<string, array{value: mixed, expires: ?int}> */
    private array $store = [];

    public function name(): string
    {
        return 'memory';
    }

    public function get(string $key): mixed
    {
        if (!$this->has($key)) {
            return null;
        }
        return $this->store[$key]['value'];
    }

    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        $this->store[$key] = [
            'value' => $value,
            'expires' => $ttl !== null ? time() + $ttl : null,
        ];
        return true;
    }

    public function delete(string $key): bool
    {
        unset($this->store[$key]);
        return true;
    }

    public function has(string $key): bool
    {
        if (!array_key_exists($key, $this->store)) {
            return false;
        }
        $expires = $this->store[$key]['expires'];
        if ($expires !== null && $expires <= time()) {
            unset($this->store[$key]);
            return false;
        }
        return true;
    }

    public function clear(): bool
    {
        $this->store = [];
        return true;
    }
}
