<?php
declare(strict_types=1);

namespace Tavaan\Testing\Fixture;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\Testing\FixtureException;

/**
 * موتور فیچر (#۸۸) — داده‌های تست و پاک‌سازی پس از تست.
 *
 * لایهٔ ۱، فاز ۱۰۳۰ (testing)، گروه testing، ثابت، غیرحیاتی.
 * تکمیل‌کنندهٔ سهرگانهٔ آزمون: Test Runner (#۸۵) + Mock (#۸۷) + Fixture (#۸۸).
 */
final class Fixture extends EngineBase implements FixtureContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, array{setup: callable, teardown: ?callable}> */
    private array $registry = [];

    /** @var array<string, mixed> فیچرهای فعال (با ترتیب فعال‌سازی). */
    private array $active = [];

    public function id(): string
    {
        return 'engine.fixture';
    }

    public function registerFixture(string $name, callable $setup, ?callable $teardown = null): self
    {
        $this->guard();
        $this->registry[$name] = ['setup' => $setup, 'teardown' => $teardown];
        return $this;
    }

    public function has(string $name): bool
    {
        $this->guard();
        return array_key_exists($name, $this->registry);
    }

    public function activate(string $name): mixed
    {
        $this->guard();
        if (!array_key_exists($name, $this->registry)) {
            throw new FixtureException($name, 'فیچر ثبت نشده است');
        }
        if (array_key_exists($name, $this->active)) {
            throw new FixtureException($name, 'ازقبل فعال است');
        }
        $data = ($this->registry[$name]['setup'])();
        $this->active[$name] = $data;
        return $data;
    }

    public function data(string $name): mixed
    {
        $this->guard();
        if (!array_key_exists($name, $this->active)) {
            throw new FixtureException($name, 'فیچر فعال نیست');
        }
        return $this->active[$name];
    }

    public function cleanup(string $name): void
    {
        $this->guard();
        if (!array_key_exists($name, $this->registry)) {
            throw new FixtureException($name, 'فیچر ثبت نشده است');
        }
        if (!array_key_exists($name, $this->active)) {
            return; // پاک‌سازیِ فیچرِ ناشناخته-فعال: بی‌اثر (idempotent)
        }
        $data = $this->active[$name];
        $teardown = $this->registry[$name]['teardown'];
        if ($teardown !== null) {
            $teardown($data);
        }
        unset($this->active[$name]);
    }

    public function cleanupAll(): void
    {
        $this->guard();
        // معکوسِ ترتیب فعال‌سازی (آخرین فعال، اولین پاک‌سازی).
        foreach (array_reverse(array_keys($this->active), true) as $name) {
            $this->cleanup($name);
        }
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

    // --- PhaseContract (فاز ۱۰۳۰: testing) ---

    public function bootstrapPhase(): int
    {
        return 1030;
    }

    public function exitGate(): string
    {
        return 'fixture-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 1030;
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
