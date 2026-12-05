<?php
declare(strict_types=1);

namespace Tavaan\Exception\Io;

use Tavaan\Exception\Io\IoException;

/**
 * استثنای IoWriteException — کد 9002.
 */
final class IoWriteException extends IoException
{
    public function __construct(string $path, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطا در نوشتن «{$path}»: {$reason}", 9002, $previous);
    }
}
