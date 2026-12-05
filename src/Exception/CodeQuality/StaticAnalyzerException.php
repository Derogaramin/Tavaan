<?php
declare(strict_types=1);

namespace Tavaan\Exception\CodeQuality;

use Tavaan\Exception\CodeQuality\CodeQualityException;

/**
 * استثنای StaticAnalyzerException — کد 12001.
 */
final class StaticAnalyzerException extends CodeQualityException
{
    public function __construct(string $field, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("ورودی تحلیل «{$value}» برای «{$field}» نامعتبر است", 12001, $previous);
    }
}
