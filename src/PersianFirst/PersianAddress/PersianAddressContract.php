<?php
declare(strict_types=1);

namespace Tavaan\PersianFirst\PersianAddress;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد آدرس فارسی (#۸۴) — مدیریت آدرس ایرانی (استان/شهر).
 *
 * دادهٔ ۳۱ استان ایران با شهرهای نماینده، اعتبارسنجی استان/شهر، نرمال‌سازی متن
 * آدرس و استخراج کد پستی (۱۰ رقمی). حیاتی در حالت بقای فارسی‌محور.
 */
interface PersianAddressContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /** @return list<string> نام ۳۱ استان ایران. */
    public function provinces(): array;

    public function provinceCount(): int;

    /** آیا نام استان معتبر است؟ (نرمال‌سازی‌حساس: ي/ك عربی → فارسی) */
    public function isValidProvince(string $name): bool;

    /**
     * شهرهای نمایندهٔ یک استان.
     *
     * @return list<string>
     * @throws \Tavaan\Exception\PersianFirst\PersianAddressException اگر استان ناشناخته باشد.
     */
    public function cities(string $province): array;

    /** آیا شهر متعلق به استان است؟ (هر دو نرمال‌سازی‌حساس). */
    public function isValidCity(string $province, string $city): bool;

    /** نرمال‌سازی متن آدرس: تبدیل ي/ك عربی، نیم‌فاصلهٔ «ها»، فشرده‌سازی فاصله. */
    public function normalizeAddress(string $address): string;

    /** استخراج کد پستی ۱۰رقمی از متن آدرس (یا null). ارقام فارسی/عربی پذیرفته می‌شود. */
    public function extractPostalCode(string $address): ?string;
}
