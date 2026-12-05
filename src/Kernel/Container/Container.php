<?php
declare(strict_types=1);

namespace Tavaan\Kernel\Container;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Engine\Container\ContainerContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\Container\BindingNotFoundException;
use Tavaan\Exception\Container\BindingCycleException;
use Tavaan\Exception\Container\BindingInstantiationException;

/**
 * موتور ظرف تزریق وابستگی (#۵) — مدیریت اتصال‌ها و تحلیل وابستگی‌ها.
 *
 * تعاریف اتصال می‌توانند نمونهٔ آماده، factory قابل‌فراخوانی، یا نام کلاس باشند.
 * تحلیل به‌صورت singleton انجام می‌شود و با نگهبان چرخه در برابر وابستگیِ
 * دوری محافظت می‌شود. لایهٔ ۰، فاز ۴۰، گروه kernel، ثابت، حیاتی، بدون وابستگی سخت.
 */
final class Container extends EngineBase implements ContainerContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, mixed> اتصال‌های ثبت‌شده */
    private array $bindings = [];

    /** @var array<string, mixed> نمونه‌های تحلیل‌شده (singleton) */
    private array $resolved = [];

    /** @var array<string, true> شناسه‌های در حال تحلیل (نگهبان چرخه) */
    private array $resolving = [];

    public function id(): string
    {
        return 'engine.container';
    }

    public function bind(string $id, mixed $definition): void
    {
        if ($this->state !== self::STATE_REGISTERED && $this->state !== self::STATE_BOOTED) {
            throw new EngineStateException($this->id(), $this->state, self::STATE_REGISTERED);
        }
        $this->bindings[$id] = $definition;
    }

    public function has(string $id): bool
    {
        return array_key_exists($id, $this->bindings) || array_key_exists($id, $this->resolved);
    }

    public function get(string $id): mixed
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state, self::STATE_BOOTED);
        }
        if (array_key_exists($id, $this->resolved)) {
            return $this->resolved[$id];
        }
        if (!array_key_exists($id, $this->bindings)) {
            throw new BindingNotFoundException($id);
        }
        $object = $this->resolve($id, $this->bindings[$id]);
        $this->resolved[$id] = $object;
        return $object;
    }

    /**
     * تحلیل یک تعریف با نگهبان چرخه.
     */
    private function resolve(string $id, mixed $definition): mixed
    {
        if (isset($this->resolving[$id])) {
            throw new BindingCycleException($id);
        }
        $this->resolving[$id] = true;
        try {
            if (is_object($definition) && !($definition instanceof \Closure)) {
                return $definition;
            }
            if (is_callable($definition)) {
                return $definition($this);
            }
            if (is_string($definition) && class_exists($definition)) {
                return new $definition();
            }
            throw new BindingInstantiationException($id, 'تعریف اتصال نامعتبر است');
        } finally {
            unset($this->resolving[$id]);
        }
    }

    // --- LayeringContract (لایهٔ ۰، بدون وابستگی — ADR-009) ---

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

    // --- PhaseContract ---

    public function bootstrapPhase(): int
    {
        return PhaseContract::PHASE_CONTAINER;
    }

    public function exitGate(): string
    {
        return 'container-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < PhaseContract::PHASE_CONTAINER;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_KERNEL;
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
