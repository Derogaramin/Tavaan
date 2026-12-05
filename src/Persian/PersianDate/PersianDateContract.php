<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianDate;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد تقویم جلالی — تبدیل میلادی/جلالی و قالب‌بندی فارسی.
 */
interface PersianDateContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * تبدیل میلادی به جلالی.
     *
     * @return array{0:int,1:int,2:int} [سال جلالی، ماه (۱-۱۲)، روز (۱-۳۱)]
     */
    public function toJalali(int $gy, int $gm, int $gd): array;

    /**
     * تبدیل جلالی به میلادی.
     *
     * @return array{0:int,1:int,2:int} [سال میلادی، ماه (۱-۱۲)، روز (۱-۳۱)]
     */
    public function toGregorian(int $jy, int $jm, int $jd): array;

    /**
     * قالب‌بندی تاریخ جلالی (j/d روز، n/m ماه، F نام ماه، Y/y سال).
     *
     * @param int|null $timestamp مهر زمان؛ null = زمان فعلی از Clock.
     */
    public function format(string $format, ?int $timestamp = null): string;
}
