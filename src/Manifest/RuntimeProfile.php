<?php
declare(strict_types=1);

namespace Tavaan\Manifest;

/**
 * پروفایل اجرایی یک جزء.
 *
 * shared: در میزبان اشتراکی قابل اجراست (منابع محدود). full: نیازمند سرور کامل است.
 */
enum RuntimeProfile: string
{
    case Shared = 'shared';
    case Full = 'full';
}
