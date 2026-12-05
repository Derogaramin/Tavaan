<?php
declare(strict_types=1);

namespace Tavaan\Manifest;

/**
 * سطح بقای یک جزء در خاموش‌سازی اضطراری.
 *
 * vital: در حالت بقا نگه داشته می‌شود. non-vital: در حالت بقا خاموش می‌شود.
 */
enum Survival: string
{
    case Vital = 'vital';
    case NonVital = 'non-vital';
}
