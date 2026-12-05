<?php
declare(strict_types=1);

namespace Tavaan\Exception\Autoloader;

use Tavaan\Exception\Autoloader\AutoloaderException;

/**
 * استثنای ClassNotFoundException — کد 7002.
 */
final class ClassNotFoundException extends AutoloaderException
{
    public function __construct(string $className, ?\Throwable $previous = null)
    {
        parent::__construct("کلاس «${className}» یافت نشد.", 7002, $previous);
    }
}
