<?php
declare(strict_types=1);

namespace Tavaan\Persian\PersianValidation;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد اعتبارسنجی فارسی — کد ملی، شبا، کارت بانکی، کد پستی، تلفن همراه.
 *
 * همهٔ متدها bool برمی‌گردانند (معتبر/نامعتبر) و در صورت نیاز ارقام فارسی/عربی
 * را پیش از اعتبارسنجی نرمال می‌کنند (وابسته به Persian Number).
 */
interface PersianValidationContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /** اعتبارسنجی کد ملی ۱۰ رقمی (الگوریتم checksum وزارت کشور). */
    public function nationalCode(string $value): bool;

    /** اعتبارسنجی شبا (IRIBAN) با ISO 13616 mod-97. */
    public function iban(string $value): bool;

    /** اعتبارسنجی کارت بانکی ۱۶ رقمی (الگوریتم Luhn). */
    public function cardNumber(string $value): bool;

    /** اعتبارسنجی کد پستی ۱۰ رقمی. */
    public function postalCode(string $value): bool;

    /** اعتبارسنجی شمارهٔ تلفن همراه (09xxxxxxxxx). */
    public function mobile(string $value): bool;
}
