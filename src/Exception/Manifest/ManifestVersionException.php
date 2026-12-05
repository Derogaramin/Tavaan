<?php
declare(strict_types=1);

namespace Tavaan\Exception\Manifest;

use Tavaan\Exception\Manifest\ManifestException;

/**
 * استثنای ManifestVersionException — کد 5005.
 */
final class ManifestVersionException extends ManifestException
{
    public function __construct(string $id, string $expected, string $actual, ?\Throwable $previous = null)
    {
        parent::__construct("نسخهٔ مانیفست «{$id}» مطابق نیست: انتظار «{$expected}»، واقعیت «{$actual}».", 5005, $previous);
    }
}
