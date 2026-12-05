<?php
declare(strict_types=1);

namespace Tavaan\Exception\Manifest;

use Tavaan\Exception\Manifest\ManifestException;

/**
 * استثنای ManifestSchemaException — کد 5003.
 */
final class ManifestSchemaException extends ManifestException
{
    public function __construct(string $id, string $field, ?\Throwable $previous = null)
    {
        parent::__construct("مانیفست «{$id}» در فیلد «{$field}» با شما مغایر است.", 5003, $previous);
    }
}
