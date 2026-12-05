<?php
declare(strict_types=1);

namespace Tavaan\Exception\Runtime;

use Tavaan\Exception\Runtime\RuntimeException;

/**
 * استثنای RuntimeErrorException — کد 8001.
 */
final class RuntimeErrorException extends RuntimeException
{
    public function __construct(int $errno, string $errstr, string $errfile, int $errline, ?\Throwable $previous = null)
    {
        parent::__construct("خطای PHP ({$errno}) در «{$errfile}:{$errline}»: {$errstr}", 8001, $previous);
    }
}
