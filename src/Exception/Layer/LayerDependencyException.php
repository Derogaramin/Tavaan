<?php
declare(strict_types=1);

namespace Tavaan\Exception\Layer;

use Tavaan\Exception\Layer\LayerException;

/**
 * استثنای LayerDependencyException — کد 3003.
 */
final class LayerDependencyException extends LayerException
{
    public function __construct(string $source, string $target, ?\Throwable $previous = null)
    {
        parent::__construct("وابستگی لایه‌ای غیرمجاز از «{$source}» به «{$target}».", 3003, $previous);
    }
}
