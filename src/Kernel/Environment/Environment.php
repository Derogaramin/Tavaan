<?php
declare(strict_types=1);

namespace Tavaan\Kernel\Environment;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;

/**
 * موتور محیط (#۳) — خواندن و فراهم‌کردن متغیرهای محیطی.
 *
 * متغیرها از getenv و $_SERVER و $_ENV خوانده می‌شوند. لایهٔ ۰، فاز ۲۰،
 * گروه kernel، ثابت، حیاتی. وابسته به engine.errorhandler (اعلامی).
 */
final class Environment extends EngineBase implements LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function id(): string
    {
        return 'engine.environment';
    }

    /**
     * دریافت مقدار یک متغیر محیطی.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        $value = getenv($key);
        if ($value === false || $value === '') {
            $value = $_SERVER[$key] ?? $_ENV[$key] ?? null;
        }
        return ($value !== null && $value !== '') ? $value : $default;
    }

    /**
     * آیا متغیر محیطی موجود است.
     */
    public function has(string $key): bool
    {
        $value = getenv($key);
        return ($value !== false && $value !== '')
            || isset($_SERVER[$key])
            || isset($_ENV[$key]);
    }

    /**
     * همهٔ متغیرهای محیطی.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        /** @var array<string, string> $merged */
        $merged = array_merge($_ENV ?? [], $_SERVER ?? []);
        return $merged;
    }

    // --- LayeringContract ---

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
        return PhaseContract::PHASE_ENVIRONMENT;
    }

    public function exitGate(): string
    {
        return 'env-loaded';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < PhaseContract::PHASE_ENVIRONMENT;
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
