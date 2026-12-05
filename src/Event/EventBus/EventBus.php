<?php
declare(strict_types=1);

namespace Tavaan\Event\EventBus;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;

/**
 * موتور گذرگاه رویداد (#۷۱) — pub/sub درون‌حافظه‌ای.
 *
 * لایهٔ ۲ (وابسته به لایه‌های ۰ و ۱)، فاز ۷۱۰ (event)، گروه event، ثابت، حیاتی.
 */
final class EventBus extends EngineBase implements EventBusContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, list<callable>> نام رویداد ← شنوندگان */
    private array $subscribers = [];

    public function id(): string
    {
        return 'engine.eventbus';
    }

    public function subscribe(string $event, callable $listener): void
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
        $this->subscribers[$event][] = $listener;
    }

    public function dispatch(string $event, mixed $payload = null): void
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
        foreach ($this->subscribers[$event] ?? [] as $listener) {
            $listener($payload);
        }
    }

    public function listeners(string $event): array
    {
        return $this->subscribers[$event] ?? [];
    }

    // --- LayeringContract (لایهٔ ۲، وابسته به لایه‌های ۰ و ۱) ---

    public function layer(): int
    {
        return LayeringContract::LAYER_TWO;
    }

    public function allowedDependencyLayers(): array
    {
        return [LayeringContract::LAYER_ZERO, LayeringContract::LAYER_ONE];
    }

    public function acceptsDependency(int $targetLayer): bool
    {
        return $targetLayer === LayeringContract::LAYER_ZERO || $targetLayer === LayeringContract::LAYER_ONE;
    }

    // --- PhaseContract (فاز ۷۱۰: event) ---

    public function bootstrapPhase(): int
    {
        return 710;
    }

    public function exitGate(): string
    {
        return 'eventbus-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 710;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_EVENT;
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
