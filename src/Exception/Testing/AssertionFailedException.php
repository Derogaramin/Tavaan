<?php
declare(strict_types=1);

namespace Tavaan\Exception\Testing;

use Tavaan\Exception\Testing\TestingException;

/**
 * استثنای AssertionFailedException — کد 11001.
 */
final class AssertionFailedException extends TestingException
{
    public function __construct(string $method, string $message, ?\Throwable $previous = null)
    {
        parent::__construct("ادعای «{$method}» شکست خورد: {$message}", 11001, $previous);
    }
}
