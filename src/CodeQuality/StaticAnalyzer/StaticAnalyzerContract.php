<?php
declare(strict_types=1);

namespace Tavaan\CodeQuality\StaticAnalyzer;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد تحلیل‌گر ایستا (#۸۹) — جایگزین PHPStan.
 *
 * تحلیل کد PHP با توکنایزر بومی (token_get_all) و شناسایی الگوهای ممنوع.
 */
interface StaticAnalyzerContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * تحلیل کد PHP و بازگرداندن نقض‌های یافت‌شده.
     *
     * @throws \Tavaan\Exception\CodeQuality\StaticAnalyzerException اگر ورودی PHP نباشد.
     */
    public function analyze(string $code): AnalysisResult;
}
