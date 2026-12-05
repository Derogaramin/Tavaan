<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianString;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;

/**
 * موتور رشتهٔ فارسی (#۷۹) — نرمال‌سازی، نیم‌فاصله، پاک‌سازی.
 *
 * لایهٔ ۰ (بدون وابستگی)، فاز ۸۲۰ (persian-first)، گروه persian-first، ثابت، حیاتی.
 * نکته: مانیفست نمونهٔ سند وابستگی engine.string (#۵۲) را ذکر کرده ولی طبقه‌بندی
 * لایهٔ ۰ به‌معنای بدون‌وابستگی است؛ عملیات نرمال‌سازی خالص‌اند و وابستگی واقعی
 * وجود ندارد، پس depends_on [] تنظیم شد (سازگار با لایهٔ ۰).
 */
final class PersianString extends EngineBase implements PersianStringContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** نیم‌فاصلهٔ ZWNJ (U+200C) */
    private const HALF_SPACE = "\u{200C}";

    /** جدول نرمال‌سازی کاراکترهای عربی → فارسی + حذف کشیده (U+0640) */
    private const NORMALIZE_TABLE = [
        'ي' => 'ی',   // U+064A (عربی) → U+06CC (فارسی)
        'ك' => 'ک',   // U+0643 → U+06A9
        'ة' => 'ه',   // U+0629 → U+0647
        'ى' => 'ی',   // U+0649 → U+06CC
        'إ' => 'ا',   // U+0625 → U+0627
        'أ' => 'ا',   // U+0623 → U+0627
        'ـ' => '',    // U+0640 (کشیده) حذف
    ];

    public function id(): string
    {
        return 'engine.persian-string';
    }

    public function normalize(string $value): string
    {
        $this->guard();
        return strtr($value, self::NORMALIZE_TABLE);
    }

    public function fixHalfSpace(string $value): string
    {
        $this->guard();
        $value = $this->cleanSpaces($value);
        // درج ZWNJ پیش از پسوندهای رایج وقتی با فاصله از ریشه جدا شده‌اند
        $suffixes = 'ها|های|هاي|هایی|ام|ات|اش|بان|بار|شناس|سازی|گیر|دان|پرست|گر|ری';
        $pattern = '/(\p{L})\s+(' . $suffixes . ')(?=\s|$|[،.؛!?])/u';
        return preg_replace($pattern, '$1' . self::HALF_SPACE . '$2', $value);
    }

    public function cleanSpaces(string $value): string
    {
        $this->guard();
        return trim(preg_replace('/\s+/u', ' ', $value));
    }

    /**
     * @throws EngineStateException اگر موتور boot نشده باشد.
     */
    private function guard(): void
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
    }

    // --- LayeringContract (لایهٔ ۰، بدون وابستگی) ---

    public function layer(): int
    {
        return LayeringContract::LAYER_ZERO;
    }

    public function allowedDependencyLayers(): array
    {
        return [];
    }

    public function acceptsDependency(int $targetLayer): bool
    {
        return false;
    }

    // --- PhaseContract (فاز ۸۲۰: persian-first) ---

    public function bootstrapPhase(): int
    {
        return 820;
    }

    public function exitGate(): string
    {
        return 'persian-string-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 820;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_PERSIAN_FIRST;
    }

    public function isVitalInSurvival(): bool
    {
        return true;
    }

    public function conflictsWith(): array
    {
        return [];
    }
}
