<?php
declare(strict_types=1);

namespace Tavaan\Exception\Engine;

use Tavaan\Exception\Engine\EngineException;

/**
 * استثنای EngineBootException — کد 1002.
 */
final class EngineBootException extends EngineException
{
    public function __construct(string $engineId, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطا در راه‌اندازی موتور «${engineId}»: ${reason}", 1002, $previous);
    }
}
