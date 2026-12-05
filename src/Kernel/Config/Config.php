<?php
declare(strict_types=1);

namespace Tavaan\Kernel\Config;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Kernel\Environment\Environment;

/**
 * موتور پیکربندی (#۴) — تجمیع و دسترسی به پیکربندی.
 *
 * مقادیر پیکربندی از منابع چندگانه (فایل، محیط، مانیفست) در یک آرایهٔ یکپارچه
 * نگه‌داری می‌شوند. لایهٔ ۱ (وابسته به لایهٔ ۰)، فاز ۳۰، گروه kernel، ثابت، حیاتی.
 */
final class Config extends EngineBase implements LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, mixed> */
    private array $items = [];

    public function __construct(
        private readonly ?Environment $environment = null,
    ) {
    }

    public function id(): string
    {
        return 'engine.config';
    }

    /**
     * بارگذاری/ادغام مقادیر پیکربندی.
     *
     * @param array<string, mixed> $items
     */
    public function load(array $items): void
    {
        $this->items = array_merge($this->items, $items);
    }

    /**
     * دریافت مقدار پیکربندی.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->items) ? $this->items[$key] : $default;
    }

    /**
     * آیا کلید پیکربندی موجود است.
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->items);
    }

    /**
     * تنظیم مقدار پیکربندی در زمان اجرا.
     */
    public function set(string $key, mixed $value): void
    {
        $this->items[$key] = $value;
    }

    /**
     * همهٔ مقادیر پیکربندی.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->items;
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

    // --- PhaseContract ---

    public function bootstrapPhase(): int
    {
        return PhaseContract::PHASE_CONFIG;
    }

    public function exitGate(): string
    {
        return 'config-validated';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < PhaseContract::PHASE_CONFIG;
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
