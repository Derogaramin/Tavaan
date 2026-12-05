<?php
declare(strict_types=1);

namespace Tavaan\Exception\PersianFirst;

use Tavaan\Exception\PersianFirst\PersianFirstException;

/**
 * استثنای PersianNumberException — کد 10002.
 */
final class PersianNumberException extends PersianFirstException
{
    public function __construct(string $field, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("مقدار عددی «{$value}» برای «{$field}» نامعتبر است.", 10002, $previous);
    }
}
