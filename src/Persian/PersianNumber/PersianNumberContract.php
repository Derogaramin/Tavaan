<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianNumber;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد اعداد فارسی — تبدیل ارقام فارسی/عربی/انگلیسی و قالب‌بندی.
 */
interface PersianNumberContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * تبدیل ارقام انگلیسی و عربی به فارسی (۰۱۲۳۴۵۶۷۸۹).
     */
    public function toPersianDigits(string $value): string;

    /**
     * تبدیل ارقام فارسی و عربی به انگلیسی (0-9).
     */
    public function toEnglishDigits(string $value): string;

    /**
     * قالب‌بندی عدد با جداکنندهٔ هزارگان فارسی و ارقام فارسی.
     *
     * @param int|float $number عدد.
     * @param int $decimals تعداد ارقام اعشار.
     */
    public function format(int|float $number, int $decimals = 0): string;

    /**
     * تجزیهٔ رشتهٔ حاوی ارقام فارسی/عربی به عدد صحیح.
     *
     * @throws \Tavaan\Exception\PersianFirst\PersianNumberException اگر رقمی یافت نشود.
     */
    public function parseInt(string $value): int;
}
