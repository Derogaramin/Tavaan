<?php
declare(strict_types=1);

namespace Tavaan\Exception\Engine;

use Tavaan\Exception\Engine\EngineException;

/**
 * استثنای EngineDependencyException — کد 1004.
 */
final class EngineDependencyException extends EngineException
{
    public function __construct(string $engineId, string $dependencyId, ?\Throwable $previous = null)
    {
        parent::__construct("موتور «{$engineId}» به «{$dependencyId}» وابسته است اما آن آماده نیست.", 1004, $previous);
    }
}
