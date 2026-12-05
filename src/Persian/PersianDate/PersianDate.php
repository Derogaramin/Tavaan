<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianDate;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Utility\Clock\Clock;
use Tavaan\Exception\PersianFirst\PersianDateException;

/**
 * موتور تقویم جلالی (#۷۷) — تبدیل میلادی/جلالی و قالب‌بندی فارسی.
 *
 * الگوریتم divmod جلالی (جمع‌بندی دور ۳۳ساله) که در کتابخانهٔ jdf مرسوم است.
 * لایهٔ ۱ (وابسته به لایهٔ ۰ = Clock)، فاز ۸۰۰ (persian-first)، گروه persian-first،
 * ثابت، حیاتی.
 */
final class PersianDate extends EngineBase implements PersianDateContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    private const MONTHS = [
        'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
        'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند',
    ];

    /**
     * مبدأ جلالی: فروردین ۱ سال ۱ = JDN ۱۹۴۸۳۲۰.
     * (مشقق از Nowruz ۱۴۰۳ = ۲۰۲۴-۰۳-۲۰ = JDN ۲۴۶۰۳۹۰؛ ۲۴۶۰۳۹۰ − ۵۱۲۰۷۰ = ۱۹۴۸۳۲۰)
     */
    private const EPOCH_JDN = 1948320;

    public function __construct(
        private readonly Clock $clock,
    ) {
    }

    public function id(): string
    {
        return 'engine.persian-date';
    }

    public function toJalali(int $gy, int $gm, int $gd): array
    {
        if ($gm < 1 || $gm > 12) {
            throw new PersianDateException('month', (string) $gm);
        }
        return self::g2j($gy, $gm, $gd);
    }

    public function toGregorian(int $jy, int $jm, int $jd): array
    {
        if ($jm < 1 || $jm > 12) {
            throw new PersianDateException('month', (string) $jm);
        }
        return self::j2g($jy, $jm, $jd);
    }

    public function format(string $format, ?int $timestamp = null): string
    {
        if (!$this->isHealthy()) {
            throw new \Tavaan\Exception\Engine\EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
        $ts = $timestamp ?? $this->clock->timestamp();
        $info = getdate($ts);
        [$jy, $jm, $jd] = self::g2j($info['year'], $info['mon'], $info['mday']);
        $out = '';
        $len = strlen($format);
        for ($i = 0; $i < $len; $i++) {
            $ch = $format[$i];
            switch ($ch) {
                case 'j':
                    $out .= (string) $jd;
                    break;
                case 'd':
                    $out .= str_pad((string) $jd, 2, '0', STR_PAD_LEFT);
                    break;
                case 'n':
                    $out .= (string) $jm;
                    break;
                case 'm':
                    $out .= str_pad((string) $jm, 2, '0', STR_PAD_LEFT);
                    break;
                case 'F':
                    $out .= self::MONTHS[$jm - 1];
                    break;
                case 'Y':
                    $out .= (string) $jy;
                    break;
                case 'y':
                    $out .= substr((string) $jy, -2);
                    break;
                case '\\':
                    $out .= $format[++$i] ?? '';
                    break;
                default:
                    $out .= $ch;
            }
        }
        return $out;
    }

    /**
     * تبدیل میلادی → جلالی از طریق JDN (Fliegel) → JDN→جلالی.
     *
     * @return array{0:int,1:int,2:int}
     */
    private static function g2j(int $gy, int $gm, int $gd): array
    {
        return self::jdnToJalali(self::gregorianToJdn($gy, $gm, $gd));
    }

    /**
     * تبدیل جلالی → میلادی از طریق جلالی→JDN → JDN→میلادی (Fliegel).
     *
     * @return array{0:int,1:int,2:int}
     */
    private static function j2g(int $jy, int $jm, int $jd): array
    {
        return self::jdnToGregorian(self::jalaliToJdn($jy, $jm, $jd));
    }

    /**
     * تعداد سال‌های کبیسهٔ جلالی در بازهٔ ۱..n (دور ۳۳ساله با ۸ کبیسه در
     * موقعیت‌های ۱،۵،۹،…،۲۹).
     */
    private static function jalaliLeapsBefore(int $n): int
    {
        return 8 * intdiv($n, 33) + intdiv(($n % 33) + 3, 4);
    }

    /**
     * روزِسال جلالی (۰-بازه) از ماه و روز.
     */
    private static function jalaliDayOfYear(int $jm, int $jd): int
    {
        return ($jm <= 6 ? ($jm - 1) * 31 : ($jm - 7) * 30 + 186) + ($jd - 1);
    }

    /**
     * Jalali → JDN: روزهای مطلق از مبدأ + EPOCH_JDN.
     */
    private static function jalaliToJdn(int $jy, int $jm, int $jd): int
    {
        $days = ($jy - 1) * 365 + self::jalaliLeapsBefore($jy - 1) + self::jalaliDayOfYear($jm, $jd);
        return self::EPOCH_JDN + $days;
    }

    /**
     * Gregorian (proleptic) → JDN (الگوریتم Fliegel/Van Flandern).
     */
    private static function gregorianToJdn(int $y, int $m, int $d): int
    {
        $a = intdiv(14 - $m, 12);
        $yy = $y + 4800 - $a;
        $mm = $m + 12 * $a - 3;
        return $d + intdiv(153 * $mm + 2, 5) + 365 * $yy
            + intdiv($yy, 4) - intdiv($yy, 100) + intdiv($yy, 400) - 32045;
    }

    /**
     * JDN → Gregorian (الگوریتم Fliegel/Van Flandern).
     *
     * @return array{0:int,1:int,2:int}
     */
    private static function jdnToGregorian(int $jdn): array
    {
        $a = $jdn + 32044;
        $b = intdiv(4 * $a + 3, 146097);
        $c = $a - intdiv(146097 * $b, 4);
        $d = intdiv(4 * $c + 3, 1461);
        $e = $c - intdiv(1461 * $d, 4);
        $m = intdiv(5 * $e + 2, 153);
        $day = $e - intdiv(153 * $m + 2, 5) + 1;
        $month = $m + 3 - 12 * intdiv($m, 10);
        $year = 100 * $b + $d - 4800 + intdiv($m, 10);
        return [$year, $month, $day];
    }

    /**
     * JDN → Jalali. D = JDN − EPOCH را با تجزیهٔ دور ۳۳ساله (۸ بلوک ۴سالهٔ
     * [۳۶۶،۳۶۵،۳۶۵،۳۶۵] + سال ۳۳ام ۳۶۵روزه) به (سال، روزِسال) تبدیل می‌کند.
     *
     * @return array{0:int,1:int,2:int}
     */
    private static function jdnToJalali(int $jdn): array
    {
        $d = $jdn - self::EPOCH_JDN;
        $c33 = intdiv($d, 12053);
        $d2 = $d % 12053;
        $sub = intdiv($d2, 1461);
        $d3 = $d2 % 1461;
        if ($sub < 8) {
            if ($d3 < 366) {
                $yis = 0;
                $doy = $d3;
            } else {
                $d3 -= 366;
                $yis = 1 + intdiv($d3, 365);
                $doy = $d3 % 365;
            }
        } else {
            $yis = 0;
            $doy = $d3;
        }
        $jy = $c33 * 33 + $sub * 4 + $yis + 1;
        if ($doy < 186) {
            $jm = 1 + intdiv($doy, 31);
            $jd = 1 + ($doy % 31);
        } else {
            $jm = 7 + intdiv($doy - 186, 30);
            $jd = 1 + (($doy - 186) % 30);
        }
        return [$jy, $jm, $jd];
    }

    // --- LayeringContract (لایهٔ ۱، وابسته به لایهٔ ۰ = Clock) ---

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

    // --- PhaseContract (فاز ۸۰۰: persian-first) ---

    public function bootstrapPhase(): int
    {
        return 800;
    }

    public function exitGate(): string
    {
        return 'persian-date-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 800;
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
