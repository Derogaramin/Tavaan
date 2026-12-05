<?php
declare(strict_types=1);

namespace Tavaan\Presentation\Router;

use Tavaan\Engine\EngineContract;
use Tavaan\Presentation\Request\RequestData;

/**
 * قرارداد مسیریاب (#۴۱) — مسیریابی، گروه‌بندی، نام‌گذاری و قید مسیر.
 *
 * وابسته به Request (#۳۸): dispatch یک RequestData می‌پذیرد. حیاتی در حالت بقای نمایش.
 * لایهٔ ۲ (نمایش)، فاز ۵۳۰ (پس از Request فاز ۵۰۰).
 */
interface RouterContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * افزودن مسیر با الگوی پارامتریک (مثلاً /users/{id}).
     *
     * @param mixed $handler callable|string کنشگر مسیر.
     * @throws \Tavaan\Exception\Presentation\RouteException اگر الگو خالی باشد.
     */
    public function addRoute(string $method, string $pattern, mixed $handler): self;

    /**
     * گروه‌بندی مسیرها با پیشوند مشترک.
     * نام متد «prefix» انتخاب شد تا با GroupContract::group() تداخل نداشته باشد.
     */
    public function prefix(string $prefix, callable $callback): self;

    /** مسیریابی درخواست و بازگرداندن RouteMatch. */
    public function dispatch(RequestData $request): RouteMatch;
}
