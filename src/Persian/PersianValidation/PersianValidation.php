<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianValidation;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Persian\PersianNumber\PersianNumber;

/**
 * موتور اعتبارسنجی فارسی (#۸۰) — کد ملی، شبا، کارت بانکی، کد پستی، تلفن.
 *
 * لایهٔ ۱ (وابسته به لایهٔ ۰ = Persian Number برای نرمال‌سازی ارقام)،
 * فاز ۸۳۰ (persian-first)، گروه persian-first، ثابت، حیاتی.
 *
 * نکته: مانیفست نمونهٔ سند، وابستگی را engine.validator (#۱۱۷) ذکر کرده؛ ولی
 * Validator هنوز ساخته نشده و نیاز واقعی زمان‌اجرایی، نرمال‌سازی ارقام است.
 * وابستگی به Persian Number انتخاب شد (ADR-012).
 */
final class PersianValidation extends EngineBase implements PersianValidationContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function __construct(
        private readonly PersianNumber $numbers,
    ) {
    }

    public function id(): string
    {
        return 'engine.persian-validation';
    }

    public function nationalCode(string $value): bool
    {
        $v = $this->digits($value);
        if (strlen($v) !== 10) {
            return false;
        }
        if (preg_match('/^(\d)\1{9}$/', $v)) {
            return false; // همهٔ ارقام یکسان نامعتبر
        }
        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $sum += (int) $v[$i] * (10 - $i);
        }
        $rem = $sum % 11;
        $control = (int) $v[9];
        $expected = $rem < 2 ? $rem : 11 - $rem;
        return $control === $expected;
    }

    public function iban(string $value): bool
    {
        $v = strtoupper($this->numbers->toEnglishDigits($value));
        $v = preg_replace('/[^A-Z0-9]/', '', $v);
        if (!preg_match('/^IR\d{24}$/', $v)) {
            return false;
        }
        // جابجایی استاندارد IBAN: BBAN + country(IR→1827) + check(2)
        $bban = substr($v, 4);
        $check = substr($v, 2, 2);
        $rearranged = $bban . '1827' . $check;
        return $this->mod97($rearranged) === 1;
    }

    public function cardNumber(string $value): bool
    {
        $v = $this->digits($value);
        if (strlen($v) !== 16) {
            return false;
        }
        $sum = 0;
        $len = strlen($v);
        for ($i = 0; $i < $len; $i++) {
            $d = (int) $v[$i];
            // از راست: هر رقم زوج‌موقعیت (شمارش از ۱) دو برابر می‌شود
            if (($len - $i) % 2 === 0) {
                $d *= 2;
                if ($d > 9) {
                    $d -= 9;
                }
            }
            $sum += $d;
        }
        return $sum % 10 === 0;
    }

    public function postalCode(string $value): bool
    {
        $v = $this->digits($value);
        if (strlen($v) !== 10) {
            return false;
        }
        return preg_match('/^(\d)\1{9}$/', $v) !== 1;
    }

    public function mobile(string $value): bool
    {
        $v = $this->numbers->toEnglishDigits($value);
        $v = preg_replace('/[\s\-()]/', '', $v);
        // نرمال‌سازی +98 و 0098 به 0
        $v = preg_replace('/^(\+98|0098)/', '0', $v);
        return preg_match('/^09\d{9}$/', $v) === 1;
    }

    /**
     * نرمال‌سازی: ارقام فارسی/عربی → انگلیسی و حذف غیررقم.
     */
    private function digits(string $value): string
    {
        return preg_replace('/\D/', '', $this->numbers->toEnglishDigits($value));
    }

    /**
     * mod 97 برای اعداد بزرگ (بدون bcmath) — پردازش رقم‌به‌رقم.
     */
    private function mod97(string $num): int
    {
        $rem = 0;
        $len = strlen($num);
        for ($i = 0; $i < $len; $i++) {
            $rem = ($rem * 10 + (int) $num[$i]) % 97;
        }
        return $rem;
    }

    // --- LayeringContract (لایهٔ ۱، وابسته به لایهٔ ۰ = Persian Number) ---

    public function layer(): int
    {
        return LayeringContract::LAYER_ONE;
    }

    public function allowedDependencyLayers(): array
    {
        return [LayeringContract::LAYER_ZERO];
    }

    public function acceptsDependency(int $targetLayer): bool
    {
        return $targetLayer === LayeringContract::LAYER_ZERO;
    }

    // --- PhaseContract (فاز ۸۳۰: persian-first) ---

    public function bootstrapPhase(): int
    {
        return 830;
    }

    public function exitGate(): string
    {
        return 'persian-validation-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 830;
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
