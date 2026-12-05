<?php
declare(strict_types=1);

namespace Tavaan\Kernel\Autoloader;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;

/**
 * موتور بارگذار کلاس (#۲) — بارگذاری PSR-4 بومی بدون Composer.
 *
 * پیشوند ریشهٔ `Tavaan\` را به دایرکتوری `src/` نگاشت می‌کند. این تنها موتوری
 * است که پیش از هر بارگذاری کلاس دیگر فعال می‌شود؛ بنابراین خود و وابستگی‌هایش
 * توسط bootstrap.php به‌صورت مستقیم require می‌شوند.
 *
 * لایهٔ ۰، فاز ۱۰، گروه kernel، ثابت (غیرقابل‌تعویض)، حیاتی.
 */
final class Autoloader extends EngineBase implements LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, string> پیشوند ← دایرکتوری پایه */
    private array $prefixes = [];

    private readonly string $srcDir;

    public function __construct(?string $srcDir = null)
    {
        $this->srcDir = $srcDir ?? dirname(__DIR__, 2);
    }

    public function id(): string
    {
        return 'engine.autoloader';
    }

    public function register(): void
    {
        parent::register();
        $this->addNamespace('Tavaan\\', $this->srcDir . '/');
        spl_autoload_register($this->loadClass(...));
    }

    /**
     * بارگذاری یک کلاس بر اساس پیشوند PSR-4.
     *
     * @return bool آیا کلاس بارگذاری شد.
     */
    public function loadClass(string $className): bool
    {
        foreach ($this->prefixes as $prefix => $base) {
            if (str_starts_with($className, $prefix)) {
                $relative = substr($className, strlen($prefix));
                $file = $base . str_replace('\\', '/', $relative) . '.php';
                if (is_file($file)) {
                    require $file;
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * افزودن نگاشت پیشوند فضای‌نام ← دایرکتوری پایه.
     */
    public function addNamespace(string $prefix, string $baseDir): void
    {
        $this->prefixes[rtrim($prefix, '\\') . '\\'] = rtrim($baseDir, '/') . '/';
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
        return PhaseContract::PHASE_AUTOLOAD;
    }

    public function exitGate(): string
    {
        return 'classes-resolvable';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < PhaseContract::PHASE_AUTOLOAD;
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
