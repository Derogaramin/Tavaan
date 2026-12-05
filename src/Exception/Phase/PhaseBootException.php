<?php
declare(strict_types=1);

namespace Tavaan\Exception\Phase;

use Tavaan\Exception\Phase\PhaseException;

/**
 * استثنای PhaseBootException — کد 4003.
 */
final class PhaseBootException extends PhaseException
{
    public function __construct(string $engineId, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطا در بوت فاز موتور «{$engineId}»: {$reason}", 4003, $previous);
    }
}
