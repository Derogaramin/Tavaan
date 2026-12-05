<?php
declare(strict_types=1);

namespace Tavaan\Event\EventBus;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد گذرگاه رویداد — pub/sub درون‌حافظه‌ای.
 *
 * ثبت شنونده برای نام رویداد و انتشار رویداد با payload به همهٔ شنوندگان.
 */
interface EventBusContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * ثبت یک شنونده برای نام رویداد.
     *
     * @param callable(mixed): void $listener
     */
    public function subscribe(string $event, callable $listener): void;

    /**
     * انتشار یک رویداد به همهٔ شنوندگان ثبت‌شده.
     *
     * @param mixed $payload دادهٔ ارسالی به شنوندگان.
     */
    public function dispatch(string $event, mixed $payload = null): void;

    /**
     * شنونده‌های ثبت‌شده برای یک نام رویداد.
     *
     * @return list<callable>
     */
    public function listeners(string $event): array;
}
