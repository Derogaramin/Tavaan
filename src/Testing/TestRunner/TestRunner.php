<?php
declare(strict_types=1);

namespace Tavaan\Testing\TestRunner;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\Testing\AssertionFailedException;

/**
 * موتور اجراکنندهٔ تست بومی (#۸۵) — جایگزین PHPUnit.
 *
 * ثبت تست‌های قابل‌فراخوانی، اجرا با شمارش پاس/شکست، و ادعاهای ساده
 * (assertTrue/assertEquals). لایهٔ ۱، فاز ۱۰۰۰ (testing)، گروه testing،
 * غیرحیاتی. شکست تست به‌صورت استثنا ثبت و در run() مهار می‌شود.
 */
final class TestRunner extends EngineBase implements TestRunnerContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var array<string, callable> */
    private array $tests = [];

    private int $pass = 0;

    private int $fail = 0;

    /** @var list<string> */
    private array $failures = [];

    public function id(): string
    {
        return 'engine.test-runner';
    }

    public function addTest(string $name, callable $test): void
    {
        $this->guard();
        $this->tests[$name] = $test;
    }

    public function assertTrue(bool $condition, string $message = ''): void
    {
        if (!$condition) {
            throw new AssertionFailedException('assertTrue', $message !== '' ? $message : 'شرط false بود');
        }
    }

    public function assertEquals(mixed $expected, mixed $actual, string $message = ''): void
    {
        if ($actual !== $expected) {
            $detail = $message !== '' ? $message : sprintf(
                'انتظار %s، واقعیت %s',
                var_export($expected, true),
                var_export($actual, true),
            );
            throw new AssertionFailedException('assertEquals', $detail);
        }
    }

    public function run(): array
    {
        $this->guard();
        $this->pass = 0;
        $this->fail = 0;
        $this->failures = [];
        foreach ($this->tests as $name => $test) {
            try {
                $test();
                $this->pass++;
            } catch (\Throwable $e) {
                $this->fail++;
                $this->failures[] = $name . ' → ' . $e->getMessage();
            }
        }
        return [
            'pass' => $this->pass,
            'fail' => $this->fail,
            'failures' => $this->failures,
        ];
    }

    public function passCount(): int
    {
        return $this->pass;
    }

    public function failCount(): int
    {
        return $this->fail;
    }

    /**
     * @throws EngineStateException اگر موتور boot نشده باشد.
     */
    private function guard(): void
    {
        if (!$this->isHealthy()) {
            throw new EngineStateException($this->id(), $this->state(), self::STATE_BOOTED);
        }
    }

    // --- LayeringContract (لایهٔ ۱، بدون وابستگی اجباری؛ می‌تواند لایهٔ ۰ بپذیرد) ---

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

    // --- PhaseContract (فاز ۱۰۰۰: testing) ---

    public function bootstrapPhase(): int
    {
        return 1000;
    }

    public function exitGate(): string
    {
        return 'test-runner-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 1000;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_TESTING;
    }

    public function isVitalInSurvival(): bool
    {
        return false;
    }

    public function conflictsWith(): array
    {
        return [];
    }
}
