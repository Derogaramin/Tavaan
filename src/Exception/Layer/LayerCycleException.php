<?php
declare(strict_types=1);

namespace Tavaan\Exception\Layer;

use Tavaan\Exception\Layer\LayerException;

/**
 * استثنای LayerCycleException — کد 3002.
 */
final class LayerCycleException extends LayerException
{
    public function __construct(string $cyclePath, ?\Throwable $previous = null)
    {
        parent::__construct("چرخهٔ وابستگی لایه‌ای: ${cyclePath}", 3002, $previous);
    }
}
