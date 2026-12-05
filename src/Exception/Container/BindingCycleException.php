<?php
declare(strict_types=1);

namespace Tavaan\Exception\Container;

use Tavaan\Exception\Container\ContainerException;

/**
 * استثنای BindingCycleException — کد 2002.
 */
final class BindingCycleException extends ContainerException
{
    public function __construct(string $cyclePath, ?\Throwable $previous = null)
    {
        parent::__construct("چرخهٔ وابستگی در اتصال‌ها: ${cyclePath}", 2002, $previous);
    }
}
