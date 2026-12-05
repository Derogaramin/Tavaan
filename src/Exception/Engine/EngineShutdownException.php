<?php
declare(strict_types=1);

namespace Tavaan\Exception\Engine;

use Tavaan\Exception\Engine\EngineException;

/**
 * استثنای EngineShutdownException — کد 1003.
 */
final class EngineShutdownException extends EngineException
{
    public function __construct(string $engineId, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطا در خاموش‌سازی موتور «${engineId}»: ${reason}", 1003, $previous);
    }
}
