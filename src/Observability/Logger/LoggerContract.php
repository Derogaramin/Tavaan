<?php
declare(strict_types=1);

namespace Tavaan\Observability\Logger;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد ثبت‌گر — قابل‌تعویض (swappable) با حداقل ۲ پیاده‌سازی.
 *
 * هر پیاده‌سازی متد log() با سطح و زمینه را فراهم می‌کند. سطوح از debug
 * (پایین‌ترین) تا critical (بالاترین).
 */
interface LoggerContract extends EngineContract
{
    public const VERSION = '0.0.1';

    public const LEVEL_DEBUG = 'debug';
    public const LEVEL_INFO = 'info';
    public const LEVEL_WARNING = 'warning';
    public const LEVEL_ERROR = 'error';
    public const LEVEL_CRITICAL = 'critical';

    /**
     * ثبت یک پیام با سطح و زمینه.
     *
     * @param array<string, mixed> $context جایگزینی {کلید} در پیام.
     */
    public function log(string $level, string $message, array $context = []): void;
}
