<?php
declare(strict_types=1);

namespace Tavaan\Exception;

/**
 * ریشهٔ همهٔ استثناهای فریمورک Tavaan.
 *
 * هر استثنای درون فریمورک باید از این کلاس مشتق شود. پرتاب \Exception یا
 * \RuntimeException درون موتورها ممنوع است؛ تنها در مرز بومی (تبدیل به
 * TavaanException) مجاز است. هر استثنا پیام فارسی و کد عددی یکتا دارد.
 */
abstract class TavaanException extends \Exception
{
    public function __construct(string $message, int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
