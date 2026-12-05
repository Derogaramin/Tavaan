<?php
declare(strict_types=1);

namespace Tavaan\Exception\Layer;

use Tavaan\Exception\Layer\LayerException;

/**
 * استثنای LayerViolationException — کد 3001.
 */
final class LayerViolationException extends LayerException
{
    public function __construct(string $source, string $target, int $sourceLayer, int $targetLayer, ?\Throwable $previous = null)
    {
        parent::__construct("نقض لایه: «{$source}» (لایهٔ {$sourceLayer}) نمی‌تواند به «{$target}» (لایهٔ {$targetLayer}) وابسته باشد.", 3001, $previous);
    }
}
