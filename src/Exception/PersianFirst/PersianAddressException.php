<?php
declare(strict_types=1);

namespace Tavaan\Exception\PersianFirst;

use Tavaan\Exception\PersianFirst\PersianFirstException;

/**
 * استثنای PersianAddressException — کد 10003.
 */
final class PersianAddressException extends PersianFirstException
{
    public function __construct(string $field, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("مقدار آدرس «{$value}» برای «{$field}» نامعتبر است.", 10003, $previous);
    }
}
