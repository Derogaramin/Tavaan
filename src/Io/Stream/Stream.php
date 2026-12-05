<?php
declare(strict_types=1);

namespace Tavaan\Io\Stream;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Io\FileNotFoundException;

/**
 * موتور جریان (#۷) — باز کردن و مدیریت جریان‌های فایل با پوشش OO.
 *
 * یک StreamHandle typed برمی‌گرداند (PHP اجازهٔ type-hint برای resource نمی‌دهد).
 * لایهٔ ۱ (وابسته به لایهٔ ۰)، فاز ۵۵ (io)، گروه io، ثابت، حیاتی.
 */
final class Stream extends EngineBase implements LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function id(): string
    {
        return 'engine.stream';
    }

    /**
     * باز کردن یک جریان فایل.
     *
     * @throws FileNotFoundException اگر باز کردن ناموفق باشد.
     */
    public function open(string $path, string $mode): StreamHandle
    {
        $resource = @fopen($path, $mode);
        if ($resource === false) {
            throw new FileNotFoundException($path);
        }
        return new StreamHandle($resource);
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

    // --- PhaseContract (فاز ۵۵: io) ---

    public function bootstrapPhase(): int
    {
        return 55;
    }

    public function exitGate(): string
    {
        return 'io-stream-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 55;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_IO;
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
