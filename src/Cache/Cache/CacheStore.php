<?php
declare(strict_types=1);

namespace Tavaan\Cache\Cache;

/**
 * پروتکل پایهٔ حافظهٔ نهانی — متدهای مشترک قرارداد موتور و درایورها.
 *
 * با تعریف جداگانهٔ این پروتکل، هم CacheContract (قرارداد موتور) و هم
 * CacheDriver (قرارداد درایور) آن را به ارث می‌برند و امضای یکسان دارند.
 */
interface CacheStore
{
    public const VERSION = '0.0.1';

    /**
     * خواندن مقدار کلید.
     *
     * @return mixed مقدار ذخیره‌شده یا null در صورت نبود/انقضا.
     */
    public function get(string $key): mixed;

    /**
     * نوشتن مقدار با زمان انقضا (ثانیه؛ null = همیشگی).
     *
     * @param mixed $value
     */
    public function set(string $key, mixed $value, ?int $ttl = null): bool;

    /**
     * حذف یک کلید.
     */
    public function delete(string $key): bool;

    /**
     * آیا کلید موجود و منقضی‌نشده است.
     */
    public function has(string $key): bool;

    /**
     * پاک‌سازی همهٔ کلیدها.
     */
    public function clear(): bool;
}
