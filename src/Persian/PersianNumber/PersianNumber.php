<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianNumber;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\PersianFirst\PersianNumberException;

/**
 * موتور اعداد فارسی (#۷۸) — تبدیل ارقام فارسی/عربی/انگلیسی و قالب‌بندی.
 *
 * لایهٔ ۰ (بدون وابستگی)، فاز ۸۱۰ (persian-first)، گروه persian-first، ثابت، حیاتی.
 * ارقام فارسی: U+06F0..U+06F9؛ ارقام عربی: U+0660..U+0669.
 */
final class PersianNumber extends EngineBase implements PersianNumberContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var string[] ارقام فارسی (۰-۹) */
    private const PERSIAN = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];

    /** @var string[] ارقام عربی (٠-٩) */
    private const ARABIC = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    /** @var string[] ارقام انگلیسی (0-9) */
    private const ENGLISH = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    /** جداکنندهٔ هزارگان فارسی (U+066C) */
    private const THOUSANDS_SEP = '٬';

    public function id(): string
    {
        return 'engine.persian-number';
    }

    public function toPersianDigits(string $value): string
    {
        $this->guard();
        $table = array_merge(
            array_combine(self::ENGLISH, self::PERSIAN),
            array_combine(self::ARABIC, self::PERSIAN),
        );
        return strtr($value, $table);
    }

    public function toEnglishDigits(string $value): string
    {
        $this->guard();
        $table = array_merge(
            array_combine(self::PERSIAN, self::ENGLISH),
            array_combine(self::ARABIC, self::ENGLISH),
        );
        return strtr($value, $table);
    }

    public function format(int|float $number, int $decimals = 0): string
    {
        $this->guard();
        $formatted = number_format((float) $number, $decimals, '.', ',');
        $persian = strtr($formatted, array_combine(self::ENGLISH, self::PERSIAN));
        return str_replace(',', self::THOUSANDS_SEP, $persian);
    }

    public function parseInt(string $value): int
    {
        $this->guard();
        $english = $this->toEnglishDigits($value);
        $digits = preg_replace('/[^0-9]/', '', $english);
        if ($digits === '') {
            throw new PersianNumberException('input', $value);
        }
        return (int) $digits;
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

    // --- PhaseContract (فاز ۸۱۰: persian-first) ---

    public function bootstrapPhase(): int
    {
        return 810;
    }

    public function exitGate(): string
    {
        return 'persian-number-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 810;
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
