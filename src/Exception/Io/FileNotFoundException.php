<?php
declare(strict_types=1);

namespace Tavaan\Exception\Io;

use Tavaan\Exception\Io\IoException;

/**
 * استثنای FileNotFoundException — کد 9001.
 */
final class FileNotFoundException extends IoException
{
    public function __construct(string $path, ?\Throwable $previous = null)
    {
        parent::__construct("فایل «{$path}» یافت نشد.", 9001, $previous);
    }
}
