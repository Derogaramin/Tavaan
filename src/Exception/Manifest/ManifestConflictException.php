<?php
declare(strict_types=1);

namespace Tavaan\Exception\Manifest;

use Tavaan\Exception\Manifest\ManifestException;

/**
 * استثنای ManifestConflictException — کد 5004.
 */
final class ManifestConflictException extends ManifestException
{
    public function __construct(string $id, ?\Throwable $previous = null)
    {
        parent::__construct("تعارض مانیفست: «{$id}» بیش از یک بار ثبت شده.", 5004, $previous);
    }
}
