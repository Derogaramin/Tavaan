<?php
declare(strict_types=1);

namespace Tavaan\Exception\Phase;

use Tavaan\Exception\Phase\PhaseException;

/**
 * استثنای PhaseViolationException — کد 4001.
 */
final class PhaseViolationException extends PhaseException
{
    public function __construct(string $engineId, int $phase, int $maxDepPhase, ?\Throwable $previous = null)
    {
        parent::__construct("نقض فاز: فاز موتور «${engineId}» (${phase}) باید بزرگ‌تر از بیشینهٔ فاز وابستگی‌ها (${maxDepPhase}) باشد.", 4001, $previous);
    }
}
