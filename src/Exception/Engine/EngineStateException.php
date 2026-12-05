<?php
declare(strict_types=1);

namespace Tavaan\Exception\Engine;

use Tavaan\Exception\Engine\EngineException;

/**
 * استثنای EngineStateException — کد 1001.
 */
final class EngineStateException extends EngineException
{
    public function __construct(string $engineId, string $currentState, string $requiredState, ?\Throwable $previous = null)
    {
        parent::__construct("موتور «${engineId}» در حالت «${currentState}» است؛ عملیات نیازمند حالت «${requiredState}» است.", 1001, $previous);
    }
}
