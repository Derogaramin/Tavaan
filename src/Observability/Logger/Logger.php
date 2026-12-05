<?php
declare(strict_types=1);

namespace Tavaan\Observability\Logger;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;

/**
 * موتور ثبت‌گر (#۳۳) — ثبت‌گری فایل‌محور با فیلتر سطح و جایگزینی زمینه.
 *
 * لایهٔ ۱ (با builtins PHP، بدون وابستگی به موتور File — هم‌لایه)، فاز ۴۵۰
 * (observability)، گروه observability، قابل‌تعویض (min ۲)، حیاتی.
 */
final class Logger extends EngineBase implements LoggerContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, int> ترتیب سطوح */
    private const LEVELS = [
        self::LEVEL_DEBUG => 0,
        self::LEVEL_INFO => 1,
        self::LEVEL_WARNING => 2,
        self::LEVEL_ERROR => 3,
        self::LEVEL_CRITICAL => 4,
    ];

    private readonly int $minLevelNum;

    public function __construct(
        private readonly string $logPath,
        string $minLevel = self::LEVEL_INFO,
    ) {
        $this->minLevelNum = self::levelNum($minLevel);
    }

    public function id(): string
    {
        return 'engine.logger';
    }

    public function log(string $level, string $message, array $context = []): void
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
        if (!array_key_exists($level, self::LEVELS)) {
            return;
        }
        if (self::LEVELS[$level] < $this->minLevelNum) {
            return;
        }
        $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] '
            . $this->interpolate($message, $context) . PHP_EOL;
        $dir = dirname($this->logPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @file_put_contents($this->logPath, $line, FILE_APPEND | LOCK_EX);
    }

    public function debug(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_DEBUG, $message, $context);
    }

    public function info(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_INFO, $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_WARNING, $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_ERROR, $message, $context);
    }

    public function critical(string $message, array $context = []): void
    {
        $this->log(self::LEVEL_CRITICAL, $message, $context);
    }

    /**
     * جایگزینی {کلید} با مقدار زمینه (PSR-3-style).
     *
     * @param array<string, mixed> $context
     */
    private function interpolate(string $message, array $context): string
    {
        $replace = [];
        foreach ($context as $key => $value) {
            if (is_scalar($value) || $value === null) {
                $replace['{' . $key . '}'] = (string) $value;
            } elseif (is_object($value)) {
                $replace['{' . $key . '}'] = $value::class;
            } else {
                $replace['{' . $key . '}'] = '[' . gettype($value) . ']';
            }
        }
        return strtr($message, $replace);
    }

    private static function levelNum(string $level): int
    {
        return self::LEVELS[$level] ?? self::LEVELS[self::LEVEL_INFO];
    }

    // --- LayeringContract (لایهٔ ۱، وابسته به لایهٔ ۰) ---

    public function layer(): int
    {
        return LayeringContract::LAYER_ONE;
    }

    public function allowedDependencyLayers(): array
    {
        return [LayeringContract::LAYER_ZERO];
    }

    public function acceptsDependency(int $targetLayer): bool
    {
        return $targetLayer === LayeringContract::LAYER_ZERO;
    }

    // --- PhaseContract (فاز ۴۵۰: observability) ---

    public function bootstrapPhase(): int
    {
        return 450;
    }

    public function exitGate(): string
    {
        return 'logger-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 450;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_OBSERVABILITY;
    }

    public function isVitalInSurvival(): bool
    {
        return true;
    }

    public function conflictsWith(): array
    {
        return [];
    }
}
