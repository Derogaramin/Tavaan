<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianString;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد رشتهٔ فارسی (#۷۹) — نرمال‌سازی، نیم‌فاصله، پاک‌سازی.
 */
interface PersianStringContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * نرمال‌سازی کاراکترهای عربی به فارسی (ي→ی، ك→ک، ة→ه، …) و حذف کشیده (ـ).
     */
    public function normalize(string $value): string;

    /**
     * اصلاح نیم‌فاصله: درج ZWNJ پیش از پسوندهای رایج (ها، های، …) و فشرده‌سازی فاصله.
     */
    public function fixHalfSpace(string $value): string;

    /**
     * پاک‌سازی فاصله‌ها: فشردهٔ فاصله‌های چندگانه و trim.
     */
    public function cleanSpaces(string $value): string;
}
