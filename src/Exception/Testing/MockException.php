<?php
declare(strict_types=1);

namespace Tavaan\Exception\Testing;

use Tavaan\Exception\Testing\TestingException;

/**
 * استثنای MockException — کد 11002.
 */
final class MockException extends TestingException
{
    public function __construct(string $method, string $value, ?\Throwable $previous = null)
    {
        parent::__construct("فراخوانی «{$method}» روی ماک بدون پیکربندی (حالت سختگیرانه)؛ {$value}", 11002, $previous);
    }
}
