<?php
declare(strict_types=1);

namespace Tavaan\Cache\Cache;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد موتور حافظهٔ نهانی — قابل‌تعویض (swappable) با حداقل ۳ درایور.
 *
 * موتور Cache یک CacheDriver تزریق‌شده را در بر می‌گیرد و عملیات را به آن
 * واگذار می‌کند. تعویض درایور (Memory/File/APCu/...) در زمان ساخت انتخاب می‌شود.
 */
interface CacheContract extends EngineContract, CacheStore
{
    public const VERSION = '0.0.1';
}
