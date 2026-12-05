<?php
declare(strict_types=1);

namespace Tavaan\Exception\Container;

use Tavaan\Exception\Container\ContainerException;

/**
 * استثنای BindingResolutionException — کد 2003.
 */
final class BindingResolutionException extends ContainerException
{
    public function __construct(string $id, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطا در تحلیل اتصال «{$id}»: {$reason}", 2003, $previous);
    }
}
