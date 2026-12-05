<?php
declare(strict_types=1);

namespace Tavaan\Exception\Autoloader;

use Tavaan\Exception\TavaanException;

/**
 * دستهٔ استثناهای Autoloader: AutoloaderException.
 * کلاس پایهٔ abstract برای استثناهای این دسته؛ constructor از ریشه ارث می‌برد.
 */
abstract class AutoloaderException extends TavaanException
{
}
