<?php
declare(strict_types=1);

namespace Tavaan\Exception\Manifest;

use Tavaan\Exception\Manifest\ManifestException;

/**
 * استثنای ManifestNotFoundException — کد 5001.
 */
final class ManifestNotFoundException extends ManifestException
{
    public function __construct(string $id, ?\Throwable $previous = null)
    {
        parent::__construct("مانیفستی برای «{$id}» یافت نشد.", 5001, $previous);
    }
}
