<?php
declare(strict_types=1);

namespace Tavaan\Exception\Container;

use Tavaan\Exception\Container\ContainerException;

/**
 * استثنای BindingNotFoundException — کد 2001.
 */
final class BindingNotFoundException extends ContainerException
{
    public function __construct(string $id, ?\Throwable $previous = null)
    {
        parent::__construct("اتصالی با شناسهٔ «{$id}» در ظرف یافت نشد.", 2001, $previous);
    }
}
