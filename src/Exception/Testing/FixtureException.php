<?php
declare(strict_types=1);

namespace Tavaan\Exception\Testing;

use Tavaan\Exception\Testing\TestingException;

/**
 * استثنای FixtureException — کد 11003.
 */
final class FixtureException extends TestingException
{
    public function __construct(string $name, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("فیچر «{$name}»: {$reason}", 11003, $previous);
    }
}
