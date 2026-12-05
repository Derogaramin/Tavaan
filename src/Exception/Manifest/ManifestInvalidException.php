<?php
declare(strict_types=1);

namespace Tavaan\Exception\Manifest;

use Tavaan\Exception\Manifest\ManifestException;

/**
 * استثنای ManifestInvalidException — کد 5002.
 */
final class ManifestInvalidException extends ManifestException
{
    public function __construct(string $id, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("مانیفست «${id}» نامعتبر است: ${reason}", 5002, $previous);
    }
}
