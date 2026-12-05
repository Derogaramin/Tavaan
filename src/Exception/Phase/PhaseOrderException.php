<?php
declare(strict_types=1);

namespace Tavaan\Exception\Phase;

use Tavaan\Exception\Phase\PhaseException;

/**
 * استثنای PhaseOrderException — کد 4002.
 */
final class PhaseOrderException extends PhaseException
{
    public function __construct(string $engineId, string $dependencyId, ?\Throwable $previous = null)
    {
        parent::__construct("نقض ترتیب بوت: «{$engineId}» پیش از وابستگی «{$dependencyId}» راه‌اندازی شد.", 4002, $previous);
    }
}
