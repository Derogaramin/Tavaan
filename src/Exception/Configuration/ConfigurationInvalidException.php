<?php
declare(strict_types=1);

namespace Tavaan\Exception\Configuration;

use Tavaan\Exception\Configuration\ConfigurationException;

/**
 * استثنای ConfigurationInvalidException — کد 6001.
 */
final class ConfigurationInvalidException extends ConfigurationException
{
    public function __construct(string $key, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("خطای پیکربندی در «${key}»: ${reason}", 6001, $previous);
    }
}
