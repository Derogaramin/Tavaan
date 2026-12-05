<?php
declare(strict_types=1);

namespace Tavaan\Testing\TestRunner;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد اجراکنندهٔ تست بومی (#۸۵) — جایگزین PHPUnit.
 *
 * ثبت تست‌های قابل‌فراخوانی، اجرا، شمارش پاس/شکست، و ادعاهای ساده.
 */
interface TestRunnerContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * افزودن یک تست با نام و فراخواننی.
     *
     * @param callable $test تابعی که بدون آرگومان فراخوانی می‌شود؛ در صورت
     *     پرتاب هر Throwable، تست شکست‌خورده ثبت می‌شود.
     */
    public function addTest(string $name, callable $test): void;

    /**
     * ادعا: شرط باید true باشد.
     *
     * @throws \Tavaan\Exception\Testing\AssertionFailedException
     */
    public function assertTrue(bool $condition, string $message = ''): void;

    /**
     * ادعا: actual باید با expected برابر (===) باشد.
     *
     * @throws \Tavaan\Exception\Testing\AssertionFailedException
     */
    public function assertEquals(mixed $expected, mixed $actual, string $message = ''): void;

    /**
     * اجرای همهٔ تست‌های ثبت‌شده.
     *
     * @return array{pass:int, fail:int, failures:list<string>}
     */
    public function run(): array;
}
