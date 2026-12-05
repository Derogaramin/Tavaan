<?php
declare(strict_types=1);

namespace Tavaan\Exception\Engine;

use Tavaan\Exception\Engine\EngineException;

/**
 * استثنای EngineContractException — کد 1005.
 */
final class EngineContractException extends EngineException
{
    public function __construct(string $engineId, string $contract, ?\Throwable $previous = null)
    {
        parent::__construct("موتور «${engineId}» قرارداد «${contract}» را نقض کرد.", 1005, $previous);
    }
}
