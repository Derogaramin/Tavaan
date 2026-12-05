<?php
declare(strict_types=1);

namespace Tavaan\Engine\Container;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد ظرف تزریق وابستگی (DI Container).
 *
 * چرخهٔ حیات از EngineContract (register/boot/shutdown) و عملیات DI از این
 * قرارداد: get/has/bind. برخلاف مستندات که register را هم برای چرخهٔ حیات و
 * هم برای اتصال (overload) به‌کار می‌برد، در پیاده‌سازی PHP اتصال با bind()
 * انجام می‌شود (PHP از overload پشتیبانی نمی‌کند — ADR-009).
 */
interface ContainerContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * تحلیل یک وابستگی بر اساس شناسه.
     *
     * @return mixed نمونهٔ تحلیل‌شده (mixed در مرز عمومی DI).
     */
    public function get(string $id): mixed;

    /**
     * آیا اتصالی با این شناسه موجود است.
     */
    public function has(string $id): bool;

    /**
     * ثبت یک تعریف اتصال (factory قابل‌فراخوانی، نام کلاس، یا نمونه).
     */
    public function bind(string $id, mixed $definition): void;
}
