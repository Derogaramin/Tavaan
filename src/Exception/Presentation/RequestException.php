<?php
declare(strict_types=1);

namespace Tavaan\Exception\Presentation;

use Tavaan\Exception\Presentation\PresentationException;

/**
 * استثنای RequestException — کد 13001.
 */
final class RequestException extends PresentationException
{
    public function __construct(string $field, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("مقدار درخواست «{$value}» برای «{$field}» نامعتبر است", 13001, $previous);
    }
}
