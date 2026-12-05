<?php
declare(strict_types=1);

namespace Tavaan\Exception\Container;

use Tavaan\Exception\Container\ContainerException;

/**
 * استثنای BindingInstantiationException — کد 2004.
 */
final class BindingInstantiationException extends ContainerException
{
    public function __construct(string $id, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطا در نمونه‌سازی «{$id}»: {$reason}", 2004, $previous);
    }
}
