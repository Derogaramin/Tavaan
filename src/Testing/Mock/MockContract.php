<?php
declare(strict_types=1);

namespace Tavaan\Testing\Mock;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد ماک (#۸۷) — ساخت دوبل‌های تست (spy/stub).
 *
 * در v0.0.1، MockDouble یک spy/stub آزاد (غیرمتعهد به اینترفیس) است که فراخوانی‌ها
 * را ثبت و مقادیر stub‌شده را بازمی‌گرداند. دوبل‌های متعهد به اینترفیس (با codegen)
 * به v0.0.۲ موکول می‌شود.
 */
interface MockContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * ساخت یک دوبلٔ تست تازه.
     *
     * @param bool $strict در حالت سختگیرانه، فراخوانی متد بدون stub → MockException.
     */
    public function createDouble(bool $strict = false): MockDouble;
}
