<?php
declare(strict_types=1);

namespace Tavaan\Engine;

/**
 * قرارداد مبنا برای همهٔ اجزای فریمورک Tavaan (موتور/ماژول/پلاگین/سرویس/تم/کیت).
 *
 * چرخهٔ حیات یکتا: register → boot → shutdown. هر جزء این قرارداد را پیاده‌سازی
 * می‌کند و حالت آن با ثابت‌های STATE_* قابل ردیابی است. نسخهٔ قرارداد با SemVer
 * مستقل است (ADR-002) و از 0.0.1 آغاز می‌شود.
 */
interface EngineContract
{
    /** نسخهٔ قرارداد (SemVer مستقل، ADR-002). */
    public const VERSION = '0.0.1';

    public const STATE_NEW = 'new';
    public const STATE_REGISTERED = 'registered';
    public const STATE_BOOTED = 'booted';
    public const STATE_SHUTDOWN = 'shutdown';

    /** ثبت جزء پیش از بوت (اتصال وابستگی‌ها، آماده‌سازی). */
    public function register(): void;

    /** راه‌اندازی جزء؛ باید پس از register و پیش از استفاده فراخوانی شود. */
    public function boot(): void;

    /** خاموش‌سازی کنترل‌شدهٔ جزء. */
    public function shutdown(): void;

    /** حالت کنونی جزء (یکی از ثابت‌های STATE_*). */
    public function state(): string;

    /** آیا جزء سالم و آمادهٔ استفاده است. */
    public function isHealthy(): bool;
}
