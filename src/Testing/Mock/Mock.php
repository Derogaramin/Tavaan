<?php
declare(strict_types=1);

namespace Tavaan\Testing\Mock;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;

/**
 * موتور ماک (#۸۷) — ساخت دوبل‌های تست (spy/stub).
 *
 * لایهٔ ۱، فاز ۱۰۲۰ (testing)، گروه testing، ثابت، غیرحیاتی.
 * مکمل Test Runner (#۸۵): امکان نوشتن آزمون واحد با دوبل‌های قابل‌کنترل.
 */
final class Mock extends EngineBase implements MockContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function id(): string
    {
        return 'engine.mock';
    }

    public function createDouble(bool $strict = false): MockDouble
    {
        $this->guard();
        return new MockDouble($strict);
    }

    /**
     * @throws EngineStateException اگر موتور boot نشده باشد.
     */
    private function guard(): void
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
    }

    // --- LayeringContract (لایهٔ ۱، می‌تواند لایهٔ ۰ بپذیرد) ---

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

    // --- PhaseContract (فاز ۱۰۲۰: testing) ---

    public function bootstrapPhase(): int
    {
        return 1020;
    }

    public function exitGate(): string
    {
        return 'mock-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 1020;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_TESTING;
    }

    public function isVitalInSurvival(): bool
    {
        return false;
    }

    public function conflictsWith(): array
    {
        return [];
    }
}
