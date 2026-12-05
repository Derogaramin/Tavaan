<?php
declare(strict_types=1);

namespace Tavaan\Testing\Mock;

use Tavaan\Exception\Testing\MockException;

/**
 * دوبلٔ تست (spy/stub) — ثبت فراخوانی و بازگرداندن مقادیر پیکربندی‌شده.
 *
 * با __call هر فراخوانی متد را ثبت می‌کند و در صورت stub، مقدار (یا نتیجهٔ callable)
 * را بازمی‌گرداند. در حالت strict، فراخوانیِ متدِ بدون stub، MockException پرتاب می‌کند.
 */
final class MockDouble
{
    /** @var array<string, array{callable:bool, value:mixed}> */
    private array $stubs = [];

    /** @var array<string, list<array<int, mixed>>> */
    private array $calls = [];

    public function __construct(
        private readonly bool $strict = false,
    ) {
    }

    /**
     * تنظیم مقدار بازگشتی ثابت برای یک متد.
     */
    public function stub(string $method, mixed $return): self
    {
        $this->stubs[$method] = ['callable' => false, 'value' => $return];
        return $this;
    }

    /**
     * تنظیم callable برای محاسبهٔ مقدار بازگشتی (با آرگومان‌های فراخوانی).
     */
    public function stubCallable(string $method, callable $fn): self
    {
        $this->stubs[$method] = ['callable' => true, 'value' => $fn];
        return $this;
    }

    /**
     * مهار هر فراخوانی متد: ثبت + بازگرداندن stub یا پرتاب در حالت strict.
     *
     * @param list<mixed> $args
     */
    public function __call(string $method, array $args): mixed
    {
        $this->calls[$method][] = array_values($args);
        if (array_key_exists($method, $this->stubs)) {
            $stub = $this->stubs[$method];
            return $stub['callable'] ? ($stub['value'])(...$args) : $stub['value'];
        }
        if ($this->strict) {
            throw new MockException($method, 'متد بدون stub فراخوانی شد');
        }
        return null;
    }

    /**
     * فهرست فراخوانی‌های یک متد (هر عنصر = آرایهٔ آرگومان‌ها).
     *
     * @return list<array<int, mixed>>
     */
    public function calls(string $method): array
    {
        return $this->calls[$method] ?? [];
    }

    public function callCount(string $method): int
    {
        return count($this->calls[$method] ?? []);
    }

    public function wasCalled(string $method): bool
    {
        return isset($this->calls[$method]);
    }
}
