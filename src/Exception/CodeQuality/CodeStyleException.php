<?php
declare(strict_types=1);

namespace Tavaan\Exception\CodeQuality;

use Tavaan\Exception\CodeQuality\CodeQualityException;

/**
 * استثنای CodeStyleException — کد 12002.
 */
final class CodeStyleException extends CodeQualityException
{
    public function __construct(string $field, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("ورودی سبک «{$value}» برای «{$field}» نامعتبر است", 12002, $previous);
    }
}
