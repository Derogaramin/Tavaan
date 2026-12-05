<?php
declare(strict_types=1);

namespace Tavaan\Utility\Clock;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;

/**
 * موتور ساعت (#۱۱۹) — انتزاع زمان برای تست‌پذیری.
 *
 * لایهٔ ۰ (بدون وابستگی)، فاز ۱۸۵ (utility)، گروه utility، ثابت، حیاتی.
 * در حالت عادی زمان واقعی را می‌دهد؛ با تزریق مهر زمان ثابت در سازنده،
 * در آزمون‌ها زمان قطعی فراهم می‌شود.
 */
final class Clock extends EngineBase implements ClockContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    private readonly ?int $fixed;

    public function __construct(?int $fixedTimestamp = null)
    {
        $this->fixed = $fixedTimestamp;
    }

    public function id(): string
    {
        return 'engine.clock';
    }

    public function now(): \DateTimeImmutable
    {
        if ($this->fixed !== null) {
            return (new \DateTimeImmutable('@' . $this->fixed))
                ->setTimezone(new \DateTimeZone(date_default_timezone_get() ?: 'UTC'));
        }
        return new \DateTimeImmutable('now');
    }

    public function timestamp(): int
    {
        return $this->fixed ?? time();
    }

    // --- LayeringContract (لایهٔ ۰، بدون وابستگی) ---

    public function layer(): int
    {
        return LayeringContract::LAYER_ZERO;
    }

    public function allowedDependencyLayers(): array
    {
        return [];
    }

    public function acceptsDependency(int $targetLayer): bool
    {
        return false;
    }

    // --- PhaseContract (فاز ۱۸۵: utility) ---

    public function bootstrapPhase(): int
    {
        return 185;
    }

    public function exitGate(): string
    {
        return 'clock-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 185;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_UTILITY;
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
