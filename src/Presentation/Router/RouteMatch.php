<?php
declare(strict_types=1);

namespace Tavaan\Presentation\Router;

/**
 * نتیجهٔ مسیریابی — شیء-مقدار غیرقابل‌تغییر.
 *
 * اگر matched=true باشد، handler و params (پارامترهای استخراج‌شده از الگو) تنظیم می‌شوند.
 */
final readonly class RouteMatch
{
    /**
     * @param bool $matched     آیا مسیری مچ شد؟
     * @param mixed $handler    کنشگر مسیر (callable|string|null).
     * @param array<string, string> $params پارامترهای مسیر (مثلاً id).
     * @param string $method    متد HTTP درخواست.
     * @param string $path      مسیر درخواست.
     */
    public function __construct(
        public readonly bool $matched,
        public readonly mixed $handler = null,
        public readonly array $params = [],
        public readonly string $method = '',
        public readonly string $path = '',
    ) {
    }
}
