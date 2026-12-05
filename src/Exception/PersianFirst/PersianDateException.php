<?php
declare(strict_types=1);

namespace Tavaan\Exception\PersianFirst;

use Tavaan\Exception\PersianFirst\PersianFirstException;

/**
 * استثنای PersianDateException — کد 10001.
 */
final class PersianDateException extends PersianFirstException
{
    public function __construct(string $field, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("مقدار تاریخ «{$value}» برای «{$field}» نامعتبر است.", 10001, $previous);
    }
}
