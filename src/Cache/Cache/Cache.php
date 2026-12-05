<?php
declare(strict_types=1);

namespace Tavaan\Cache\Cache;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;

/**
 * موتور حافظهٔ نهانی (#۶۲) — قابل‌تعویض (swappable) با حداقل ۳ درایور.
 *
 * یک CacheDriver تزریق‌شده (Memory/File/APCu) را در بر می‌گیرد و عملیات را
 * به آن واگذار می‌کند. لایهٔ ۲، فاز ۶۰۰ (persistence)، گروه persistence، حیاتی.
 */
final class Cache extends EngineBase implements CacheContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function __construct(
        private readonly CacheDriver $driver,
    ) {
    }

    public function id(): string
    {
        return 'engine.cache';
    }

    /**
     * درایور فعال (برای بازرسی یا تعویض در زمان ساخت).
     */
    public function driver(): CacheDriver
    {
        return $this->driver;
    }

    public function get(string $key): mixed
    {
        $this->guard();
        return $this->driver->get($key);
    }

    public function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        $this->guard();
        return $this->driver->set($key, $value, $ttl);
    }

    public function delete(string $key): bool
    {
        $this->guard();
        return $this->driver->delete($key);
    }

    public function has(string $key): bool
    {
        $this->guard();
        return $this->driver->has($key);
    }

    public function clear(): bool
    {
        $this->guard();
        return $this->driver->clear();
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

    // --- PhaseContract (فاز ۶۰۰: persistence) ---

    public function bootstrapPhase(): int
    {
        return 600;
    }

    public function exitGate(): string
    {
        return 'cache-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 600;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_PERSISTENCE;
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
