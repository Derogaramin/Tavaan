<?php
declare(strict_types=1);

namespace Tavaan\Io\File;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Io\FileNotFoundException;
use Tavaan\Exception\Io\IoWriteException;

/**
 * موتور پرونده (#۶) — عملیات فایل بومی (بدون وابستگی).
 *
 * خواندن، نوشتن، وجود، حذف، ساخت دایرکتوری، و اندازهٔ فایل با PHP builtins.
 * لایهٔ ۱ (وابسته به لایهٔ ۰)، فاز ۵۰ (io)، گروه io، ثابت، حیاتی.
 */
final class File extends EngineBase implements LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function id(): string
    {
        return 'engine.file';
    }

    /**
     * خواندن محتوای یک فایل.
     *
     * @throws FileNotFoundException اگر فایل نباشد یا خواندن ناموفق باشد.
     */
    public function read(string $path): string
    {
        if (!is_file($path)) {
            throw new FileNotFoundException($path);
        }
        $content = @file_get_contents($path);
        if ($content === false) {
            throw new FileNotFoundException($path);
        }
        return $content;
    }

    /**
     * نوشتن محتوا در یک فایل (دایرکتوری والد خودکار ساخته می‌شود).
     *
     * @throws IoWriteException اگر نوشتن ناموفق باشد.
     */
    public function write(string $path, string $content): void
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $written = @file_put_contents($path, $content);
        if ($written === false) {
            throw new IoWriteException($path, 'file_put_contents ناموفق بود');
        }
    }

    /**
     * آیا فایل موجود است.
     */
    public function exists(string $path): bool
    {
        return is_file($path);
    }

    /**
     * حذف یک فایل.
     *
     * @throws FileNotFoundException اگر فایل نباشد.
     * @throws IoWriteException اگر حذف ناموفق باشد.
     */
    public function delete(string $path): void
    {
        if (!is_file($path)) {
            throw new FileNotFoundException($path);
        }
        if (!@unlink($path)) {
            throw new IoWriteException($path, 'unlink ناموفق بود');
        }
    }

    /**
     * ساخت دایرکتوری (بازگشتی).
     *
     * @throws IoWriteException اگر ساخت ناموفق باشد.
     */
    public function mkdir(string $path, int $mode = 0755): void
    {
        if (!is_dir($path) && !@mkdir($path, $mode, true)) {
            throw new IoWriteException($path, 'mkdir ناموفق بود');
        }
    }

    /**
     * اندازهٔ فایل به بایت.
     *
     * @throws FileNotFoundException اگر فایل نباشد.
     */
    public function size(string $path): int
    {
        if (!is_file($path)) {
            throw new FileNotFoundException($path);
        }
        $size = @filesize($path);
        if ($size === false) {
            throw new FileNotFoundException($path);
        }
        return $size;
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

    // --- PhaseContract (فاز ۵۰: io) ---

    public function bootstrapPhase(): int
    {
        return 50;
    }

    public function exitGate(): string
    {
        return 'io-file-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 50;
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
