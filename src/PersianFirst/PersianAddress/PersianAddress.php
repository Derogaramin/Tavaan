<?php
declare(strict_types=1);

namespace Tavaan\PersianFirst\PersianAddress;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\PersianFirst\PersianAddressException;

/**
 * موتور آدرس فارسی (#۸۴) — مدیریت آدرس ایرانی (استان/شهر).
 *
 * لایهٔ ۱، فاز ۸۷۰ (persian-first)، گروه persian-first، ثابت، **حیاتی**.
 * دادهٔ ۳۱ استان ایران با شهرهای نماینده (مرکز استان + شهرهای بزرگ؛ فهرستِ شهرها
 * نماینده است نه جامع — تکمیل به v0.0.۲).
 */
final class PersianAddress extends EngineBase implements PersianAddressContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, list<string>> استان → شهرهای نماینده (مرکز استان اول). */
    private const CITIES = [
        'آذربایجان شرقی' => ['تبریز', 'مراغه', 'اهر', 'میانه'],
        'آذربایجان غربی' => ['ارومیه', 'خوی', 'مهاباد', 'بوکان'],
        'اردبیل' => ['اردبیل', 'خلخال', 'پارس‌آباد', 'مشگین‌شهر'],
        'اصفهان' => ['اصفهان', 'کاشان', 'نجف‌آباد', 'خمینی‌شهر'],
        'البرز' => ['کرج', 'نظرآباد', 'اشتهارد', 'فردیس'],
        'ایلام' => ['ایلام', 'دهلران', 'مهران', 'ایوان'],
        'بوشهر' => ['بوشهر', 'برازجان', 'گناوه', 'کنگان'],
        'تهران' => ['تهران', 'ورامین', 'اسلام‌شهر', 'شهریار'],
        'چهارمحال و بختیاری' => ['شهرکرد', 'بروجن', 'فارسان', 'لردگان'],
        'خراسان جنوبی' => ['بیرجند', 'قائنات', 'فردوس', 'نهبندان'],
        'خراسان رضوی' => ['مشهد', 'نیشابور', 'سبزوار', 'تربت حیدریه'],
        'خراسان شمالی' => ['بجنورد', 'اسفراین', 'شیروان', 'آشخانه'],
        'خوزستان' => ['اهواز', 'آبادان', 'دزفول', 'ماهشهر'],
        'زنجان' => ['زنجان', 'ابهر', 'خدابنده', 'طارم'],
        'سمنان' => ['سمنان', 'شاهرود', 'دامغان', 'گرمسار'],
        'سیستان و بلوچستان' => ['زاهدان', 'زابل', 'چابهار', 'ایرانشهر'],
        'فارس' => ['شیراز', 'مرودشت', 'کازرون', 'جهرم'],
        'قزوین' => ['قزوین', 'تاکستان', 'البرز', 'آبیک'],
        'قم' => ['قم', 'کهک', 'جعفریه', 'قنوات'],
        'کردستان' => ['سنندج', 'سقز', 'مریوان', 'بانه'],
        'کرمان' => ['کرمان', 'رفسنجان', 'سیرجان', 'زرند'],
        'کرمانشاه' => ['کرمانشاه', 'اسلام‌آباد غرب', 'هرسین', 'صحنه'],
        'کهگیلویه و بویراحمد' => ['یاسوج', 'گچساران', 'دهدشت', 'سوق'],
        'گلستان' => ['گرگان', 'گنبد کاووس', 'علی‌آباد کتول', 'آق‌قلا'],
        'گیلان' => ['رشت', 'بندر انزلی', 'لاهیجان', 'آستارا'],
        'لرستان' => ['خرم‌آباد', 'بروجرد', 'دورود', 'الیگودرز'],
        'مازندران' => ['ساری', 'بابل', 'آمل', 'قائم‌شهر'],
        'مرکزی' => ['اراک', 'ساوه', 'خمین', 'محلات'],
        'هرمزگان' => ['بندرعباس', 'میناب', 'قشم', 'بندر لنگه'],
        'همدان' => ['همدان', 'نهاوند', 'ملایر', 'تویسرکان'],
        'یزد' => ['یزد', 'میبد', 'اردکان', 'بافق'],
    ];

    public function id(): string
    {
        return 'engine.persian-address';
    }

    public function provinces(): array
    {
        $this->guard();
        return array_keys(self::CITIES);
    }

    public function provinceCount(): int
    {
        $this->guard();
        return count(self::CITIES);
    }

    public function isValidProvince(string $name): bool
    {
        $this->guard();
        return array_key_exists($this->normalizeKey($name), self::CITIES);
    }

    public function cities(string $province): array
    {
        $this->guard();
        $key = $this->normalizeKey($province);
        if (!array_key_exists($key, self::CITIES)) {
            throw new PersianAddressException('province', $province);
        }
        return self::CITIES[$key];
    }

    public function isValidCity(string $province, string $city): bool
    {
        $this->guard();
        $key = $this->normalizeKey($province);
        if (!array_key_exists($key, self::CITIES)) {
            return false;
        }
        $normalizedCity = $this->normalizeKey($city);
        foreach (self::CITIES[$key] as $c) {
            if ($this->normalizeKey($c) === $normalizedCity) {
                return true;
            }
        }
        return false;
    }

    public function normalizeAddress(string $address): string
    {
        $this->guard();
        // تبدیل کاراکترهای عربی به فارسی + نیم‌فاصلهٔ «ها» + فشرده‌سازی فاصله.
        $s = str_replace(['ي', 'ك'], ['ی', 'ک'], $address);
        $s = preg_replace('/(\S)\s+ها/u', '$1‌ها', $s); // فاصلهٔ پیش از «ها» → ZWNJ
        $s = preg_replace('/\s+/u', ' ', $s);
        return trim($s);
    }

    public function extractPostalCode(string $address): ?string
    {
        $this->guard();
        // ارقام فارسی/عربی → ASCII، سپس جستجوی ۱۰ رقم.
        $ascii = str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            range('0', '9'),
            $address
        );
        if (preg_match('/\d{10}/', $ascii, $m)) {
            return $m[0];
        }
        return null;
    }

    /**
     * کلید نرمال‌شده برای جستجوی نرمال‌سازی‌حساس (ي/ك عربی، فشرده‌سازی، trim).
     */
    private function normalizeKey(string $value): string
    {
        $s = str_replace(['ي', 'ك'], ['ی', 'ک'], $value);
        $s = preg_replace('/\s+/u', ' ', $s);
        return trim($s);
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

    // --- LayeringContract (لایهٔ ۱، می‌تواند لایهٔ ۰ بپذیرد) ---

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

    // --- PhaseContract (فاز ۸۷۰: persian-first) ---

    public function bootstrapPhase(): int
    {
        return 870;
    }

    public function exitGate(): string
    {
        return 'persian-address-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 870;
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
