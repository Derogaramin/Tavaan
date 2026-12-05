<?php
declare(strict_types=1);

namespace Tavaan\Utility\Clock;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد ساعت — انتزاع زمان برای تست‌پذیری.
 *
 * امکان تزریق زمان ثابت در آزمون‌ها؛ در حالت عادی زمان واقعی را برمی‌گرداند.
 */
interface ClockContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * لحظهٔ فعلی (یا ثابت‌شده در ساخت).
     */
    public function now(): \DateTimeImmutable;

    /**
     * مهر زمان یونیکس (ثانیه).
     */
    public function timestamp(): int;
}
