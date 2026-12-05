<?php
declare(strict_types=1);

namespace Tavaan\Kernel\ErrorHandler;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\TavaanException;
use Tavaan\Exception\Runtime\RuntimeErrorException;

/**
 * موتور مدیریت خطا (#۱) — نخستین موتور (فاز ۰).
 *
 * خطاهای PHP را به TavaanException (RuntimeErrorException) تبدیل می‌کند و
 * استثناهای غیردریافت‌شده را با پیام فارسی نمایش می‌دهد. این موتور، مرز بومی
 * تبدیل \Throwable به TavaanException است.
 *
 * لایهٔ ۰، فاز ۰، گروه kernel، ثابت، حیاتی. بدون وابستگی.
 */
final class ErrorHandler extends EngineBase implements LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var callable(int,string,string,int): bool|null */
    private $previousErrorHandler = null;

    /** @var callable(\Throwable): void|null */
    private $previousExceptionHandler = null;

    public function id(): string
    {
        return 'engine.errorhandler';
    }

    public function register(): void
    {
        parent::register();
        $this->previousErrorHandler = set_error_handler($this->handleError(...));
        $this->previousExceptionHandler = set_exception_handler($this->handleException(...));
    }

    public function shutdown(): void
    {
        restore_exception_handler();
        restore_error_handler();
        parent::shutdown();
    }

    /**
     * تبدیل خطای PHP به استثنای Tavaan (مرز بومی).
     *
     * @return bool آیا خطا پردازش شد (true = عدم پردازش پیش‌فرض).
     */
    public function handleError(int $errno, string $errstr, string $errfile = '', int $errline = 0): bool
    {
        if (!(error_reporting() & $errno)) {
            return false; // خطای خاموش‌شده با @
        }
        throw new RuntimeErrorException($errno, $errstr, $errfile, $errline);
    }

    /**
     * مدیریت استثنای غیردریافت‌شده: بسته‌بندی در TavaanException و نمایش فارسی.
     */
    public function handleException(\Throwable $e): void
    {
        $tavaan = $e instanceof TavaanException
            ? $e
            : new RuntimeErrorException(
                (int) ($e->getCode() ?: 1),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine(),
                $e,
            );
        $this->render($tavaan);
    }

    /**
     * نمایش پیام خطای فارسی (CLI: stderr؛ غیرCLI: پاسخ ۵۰۰).
     */
    private function render(TavaanException $e): void
    {
        $message = 'خطای غیرقابل‌پیش‌بینی: ' . $e->getMessage();
        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, $message . PHP_EOL);
        } else {
            http_response_code(500);
            echo $message;
        }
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
        return PhaseContract::PHASE_ERROR_BOOTSTRAP;
    }

    public function exitGate(): string
    {
        return 'error-handler-active';
    }

    public function acceptsPhase(int $phase): bool
    {
        return false; // فاز ۰: هیچ وابستگی‌ای نباید فاز کم‌تر داشته باشد.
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
