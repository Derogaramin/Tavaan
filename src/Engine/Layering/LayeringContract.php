<?php
declare(strict_types=1);

namespace Tavaan\Engine\Layering;

/**
 * قرارداد لایه‌بندی سازمانی: هر جزء در یک لایهٔ وابستگی (۰ تا ۳) قرار دارد.
 *
 * وابستگی فقط رو به پایین مجاز است (بدون چرخه). ماتریس:
 *   لایهٔ ۰: بدون وابستگی (ErrorHandler, Container, String, ...)
 *   لایهٔ ۱: وابستگی حداقلی (فقط به ۰)
 *   لایهٔ ۲: وابستگی میانی (به ۰ و ۱)
 *   لایهٔ ۳: وابستگی حداکثری (هماهنگ‌کننده‌ها)
 * نقض توسط LayerViolationException پرتاب می‌شود.
 */
interface LayeringContract
{
    public const VERSION = '0.0.1';

    public const LAYER_ZERO = 0;
    public const LAYER_ONE = 1;
    public const LAYER_TWO = 2;
    public const LAYER_THREE = 3;

    /** لایهٔ سازمانی این جزء (۰ تا ۳). */
    public function layer(): int;

    /**
     * لایه‌هایی که این جزء مجاز است به آنها وابسته شود.
     *
     * @return list<int>
     */
    public function allowedDependencyLayers(): array;

    /** آیا این جزء مجاز است به جزئی در لایهٔ target وابسته شود. */
    public function acceptsDependency(int $targetLayer): bool;
}
