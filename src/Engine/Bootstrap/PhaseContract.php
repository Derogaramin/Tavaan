<?php
declare(strict_types=1);

namespace Tavaan\Engine\Bootstrap;

/**
 * قرارداد فاز بوت: هر موتور در یک «باند ترتیب راه‌اندازی» قرار دارد (ADR-008 طراحی).
 *
 * قاعدهٔ ترتیب: phase(موتور) > max(phase(وابستگی‌ها)). شمارهٔ فاز منتشرشده هرگز
 * تغییر نمی‌کند (ADR-005 طراحی). نقض توسط PhaseViolationException پرتاب می‌شود.
 */
interface PhaseContract
{
    public const VERSION = '0.0.1';

    public const PHASE_ERROR_BOOTSTRAP = 0;
    public const PHASE_AUTOLOAD = 10;
    public const PHASE_ENVIRONMENT = 20;
    public const PHASE_CONFIG = 30;
    public const PHASE_CONTAINER = 40;

    /** شمارهٔ فاز بوت این موتور. */
    public function bootstrapPhase(): int;

    /** دروازهٔ خروج فاز (تگ انسانی، مثلاً container-ready). */
    public function exitGate(): string;

    /** آیا فاز data با ترتیب بوت سازگار است. */
    public function acceptsPhase(int $phase): bool;
}
