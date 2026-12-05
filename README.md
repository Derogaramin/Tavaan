# Tavaan — فریمورک PHP 8.4 فارسی‌محور و بدون‌وابستگی

> **بنیان‌گذار:** Amin Derogar (Derogaramin) · **مقصد رسمی:** [TavaanOfficial](https://github.com/TavaanOfficial)
> **مستندات:** [Tavaan-Docs](https://github.com/Derogaramin/Tavaan-Docs) · **نسخهٔ فعلی:** 0.0.1 (پایداری: در حال توسعه)

Tavaan یک فریمورک PHP 8.4 است که **فارسی را در مرکز معماری** قرار می‌دهد، نه در لبه. تقویم جلالی، اعتبارسنجی بومی (کد ملی/شبا/کارت بانکی/کد پستی)، پرداخت/پیامک/پست ایرانی و RTL در هسته قرار دارند. این فریمورک **بدون هیچ وابستگی بیرونی** است (بدون Composer، بدون `vendor/`) و هر قابلیت با ابزار بومی پیاده‌سازی می‌شود.

## اصول غیرقابل‌مذاکره

- **PHP 8.4**: هر فایل با `declare(strict_types=1);` آغاز می‌شود؛ نوع‌دهی کامل (پارامتر/بازگشت/خواص).
- **بدون‌وابستگی بیرونی**: هیچ بستهٔ Composer؛ جایگزینی بومی برای PHPUnit/PHPStan/Monolog/Guzzle/Doctrine.
- **فارسی‌محوری**: پیام خطا، رابط و لاگ به‌طور پیش‌فرض فارسی‌اند؛ نیم‌فاصلهٔ ZWNJ و اعداد فارسی الزامی؛ تقویم جلالی در هسته.
- **قراردادمحور**: هر جزء قرارداد (Contract) با نسخهٔ SemVer دارد؛ پیاده‌ساز بدون تصمیم شخصی اجرا می‌کند.
- **موتور-محور**: ۱۲۴ موتور + ۳ سرویس در ۲۳ گروه؛ هر موتور مسئولیت فنی واحد دارد.
- **بدون بازگشت تاریخچه**: هر تغییر اتمیک و دائمی است؛ اصلاح فایل قدیمی از طریق کامیت جدید، نه force-push.

## ساختار مخزن

```
src/          # کد PHP (فضای‌نام Tavaan\، PSR-4)
  Engine/     # EngineContract + قراردادهای ISP (Layering/Bootstrap/Group/Container)
  Exception/  # سلسلهٔ TavaanException
  Manifest/   # خوانش و اعتبارسنجی مانیفست
  Kernel/     # موتورهای گروه kernel (ErrorHandler/Autoloader/Environment/Config/Container)
  Io/         # موتورهای گروه io
  Runtime/    # قراردادهای اجرا (HTTP/CLI/Worker)
  Cli/        # قرارداد خط فرمان
  PersianFirst/  # قرارداد PersianFirstContract
engines/      # مانیفست + مستندات ممیزی هر موتور (۱۹ فایل)
docs/adr/     # ADRهای پیاده‌سازی
tests/        # خروجی اجرای تست بومی
tools/        # ابزارهای CI بومی (framework_check.py)
```

## لایه‌ها و فازها

- **۴ لایهٔ سازمانی** (۰: بدون‌وابستگی → ۳: هماهنگ‌کننده‌ها): وابستگی فقط رو به پایین.
- **فازهای بوت** (باند ترتیب راه‌اندازی): `phase(موتور) > max(phase(وابستگی‌ها))`.
- **۲۳ گروه موضوعی**: `kernel`, `io`, `persistence`, `orm`, `security`, `observability`, `presentation`, `orchestration`, `utility`, `cache`, `queue`, `event`, `server`, `persian-first`, ...

## شروع سریع

```bash
git clone https://github.com/Derogaramin/Tavaan.git
cd Tavaan
python3 tools/framework_check.py   # دروازهٔ استاتیک بومی (Python، بدون نیاز به PHP)
php tests/smoke.php                # آزمون دودی زمان‌اجرایی هسته (نیازمند PHP 8.4)
```

> راه‌اندازی PHP 8.4 در ساندباکس (باینری استاتیک، بدون root): طبق سند `PHP_DEV_ENV_SETUP.md`. آزمون دودی `tests/smoke.php` هسته و موتورهای پیاده‌سازی‌شده را در زمان اجرا راستی‌آزمایی می‌کند. دروازهٔ کامل CI (تحلیل‌گر استاتیک → سبک کد → نگهبان منسوخی → اجرای تست → تست امنیت) با موتورهای بومی #۸۹-#۹۱ پیاده‌سازی می‌شود.

## نسخه‌بندی

هر جزء و قرارداد، SemVer مستقل دارد؛ همه از `0.0.1` آغاز می‌شوند و با تغییرات ارتقاء می‌یابند (پیش از پایداری، `0.x.y`). رجوع به ADR-002.

## مجوز

MIT (کد) — رجوع به [LICENSE](LICENSE). مستندات در مخزن جداگانه تحت CC BY-SA 4.0.

---

*بنیان‌گذار:* Amin Derogar (Derogaramin) · *مقصد رسمی:* [TavaanOfficial](https://github.com/TavaanOfficial)
