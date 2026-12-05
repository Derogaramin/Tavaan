<?php
declare(strict_types=1);

namespace Tavaan\Testing\Fixture;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد فیچر (#۸۸) — داده‌های تست و پاک‌سازی پس از تست.
 *
 * مدیرِ فیچر با رجیستریِ نام‌دار: هر فیچر یک setup (ساخت داده) و یک teardown
 * (پاک‌سازی) اختیاری دارد. چرخه: register → activate → data → cleanup / cleanupAll.
 */
interface FixtureContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * ثبت یک فیچر نام‌دار با回调 setup و teardown اختیاری.
     *
     * @param callable $setup    تابع ساخت دادهٔ تست (بدون آرگومان، مقدار بازگشتی = داده).
     * @param ?callable $teardown تابع پاک‌سازی (آرگومان = دادهٔ ساخته‌شده).
     */
    public function registerFixture(string $name, callable $setup, ?callable $teardown = null): self;

    /** آیا فیچری با این نام ثبت شده؟ */
    public function has(string $name): bool;

    /**
     * فعال‌سازی فیچر: اجرای setup و ذخیرهٔ داده.
     *
     * @throws \Tavaan\Exception\Testing\FixtureException اگر نام ناشناخته یا ازقبل فعال باشد.
     */
    public function activate(string $name): mixed;

    /**
     * بازخوانی دادهٔ فیچر فعال.
     *
     * @throws \Tavaan\Exception\Testing\FixtureException اگر فعال نباشد.
     */
    public function data(string $name): mixed;

    /**
     * پاک‌سازی یک فیچر فعال (اجرای teardown)؛ برای فیچرِ ناشناخته استثنا می‌اندازد.
     */
    public function cleanup(string $name): void;

    /** پاک‌سازی همهٔ فیچرهای فعال (به‌ترتیب معکوس فعال‌سازی). */
    public function cleanupAll(): void;
}
