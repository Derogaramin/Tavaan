<?php
declare(strict_types=1);

namespace Tavaan\Engine;

use Tavaan\Exception\Engine\EngineStateException;

/**
 * پایهٔ abstract برای موتورها: ردیابی حالت + نگهبان چرخهٔ حیات.
 *
 * وجود این کلاس abstract با ADR-00۵ توجیه می‌شود (رفتار مشترک واقعی: نگهبان
 * ترتیب چرخهٔ حیات). زیرکلاس‌ها باید id() را پیاده کنند و در صورت نیاز boot()
 * و shutdown() را با منطق اختصاصی بازنویسی کنند (با فراخوانی parent برای
 * به‌روزرسانی حالت).
 */
abstract class EngineBase implements EngineContract
{
    protected string $state = self::STATE_NEW;

    /** شناسهٔ مانیفست جزء (مثلاً engine.errorhandler). */
    abstract public function id(): string;

    public function register(): void
    {
        if ($this->state !== self::STATE_NEW) {
            throw new EngineStateException($this->id(), $this->state, self::STATE_REGISTERED);
        }
        $this->state = self::STATE_REGISTERED;
    }

    public function boot(): void
    {
        if ($this->state !== self::STATE_REGISTERED) {
            throw new EngineStateException($this->id(), $this->state, self::STATE_BOOTED);
        }
        $this->state = self::STATE_BOOTED;
    }

    public function shutdown(): void
    {
        if ($this->state !== self::STATE_BOOTED) {
            throw new EngineStateException($this->id(), $this->state, self::STATE_SHUTDOWN);
        }
        $this->state = self::STATE_SHUTDOWN;
    }

    public function state(): string
    {
        return $this->state;
    }

    public function isHealthy(): bool
    {
        return $this->state === self::STATE_BOOTED;
    }
}
