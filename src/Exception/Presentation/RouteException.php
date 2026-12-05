<?php
declare(strict_types=1);

namespace Tavaan\Exception\Presentation;

use Tavaan\Exception\Presentation\PresentationException;

/**
 * استثنای RouteException — کد 13002.
 */
final class RouteException extends PresentationException
{
    public function __construct(string $route, string $reason, ?\Throwable $previous = null)
    {
        parent::__construct("مسیر «{$route}»: {$reason}", 13002, $previous);
    }
}
