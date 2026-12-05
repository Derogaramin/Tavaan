<?php
declare(strict_types=1);

namespace Tavaan\Cache\Cache;

/**
 * قرارداد درایور حافظهٔ نهانی — نشانگر پیاده‌سازی‌های قابل‌تعویض.
 *
 * هر درایور (Memory/File/APCu) این قرارداد را پیاده می‌کند و توسط موتور
 * Cache در بر گرفته می‌شود.
 */
interface CacheDriver extends CacheStore
{
    public const VERSION = '0.0.1';

    /**
     * نام درایور (مثلاً «memory»، «file»، «apcu»).
     */
    public function name(): string;
}
