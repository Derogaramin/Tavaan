<?php
declare(strict_types=1);

namespace Tavaan\CodeQuality\CodeStyle;

use Tavaan\Engine\EngineContract;
use Tavaan\CodeQuality\StaticAnalyzer\AnalysisResult;

/**
 * قرارداد سبک کد (#۹۰) — فرمت‌دهی PSR-12 و اصلاح خودکار (جایگزین PHP CS Fixer).
 *
 * هم‌گروه Static Analyzer (#۸۹): آن الگوهای ممنوع را می‌یابد، این سبک قالب‌بندی را
 * تحلیل و اصلاح می‌کند. تحلیل بر اساس خط (line-based) است.
 */
interface CodeStyleContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * تحلیل سبک کد و بازگرداندن نقض‌های قالب‌بندی.
     *
     * قواعد: long-line (>۱۲۰)، trailing-whitespace، tab-indent، crlf، no-final-newline.
     *
     * @throws \Tavaan\Exception\CodeQuality\CodeStyleException اگر ورودی خالی باشد.
     */
    public function analyze(string $code): AnalysisResult;

    /**
     * اصلاح خودکارِ نقض‌های امن: CRLF→LF، تب→۴ فاصله، حذف فاصلهٔ ته‌خطی،
     * افزودن خط‌آخر. نقض‌های غیرقابل‌اصلاح (مانند long-line) دست‌نخورده باقی می‌مانند.
     */
    public function fix(string $code): string;
}
