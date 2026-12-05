<?php
declare(strict_types=1);

namespace Tavaan\CodeQuality\StaticAnalyzer;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\CodeQuality\StaticAnalyzerException;

/**
 * موتور تحلیل‌گر ایستا (#۸۹) — جایگزین PHPStan با توکنایزر بومی.
 *
 * لایهٔ ۲ (می‌تواند به لایه‌های ۰/۱ وابسته باشد)، فاز ۱۰۴۰ (code-quality)،
 * گروه code-quality، ثابت، غیرحیاتی. نقض‌های شناسایی‌شده:
 *   - no-eval:        استفاده از eval
 *   - no-exit:        استفاده از die/exit
 *   - no-debug-func:  توابع دیباگ (var_dump/print_r/dump/dd)
 *   - no-todo:        نظرات TODO/FIXME/XXX
 *   - no-suppression: عملگر @ (پنهان‌سازی خطا)
 *   - strict-types:   فقدان declare(strict_types=1)
 */
final class StaticAnalyzer extends EngineBase implements StaticAnalyzerContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var list<string> توابع دیباگ ممنوع */
    private const DEBUG_FUNCS = ['var_dump', 'print_r', 'dump', 'dd', 'var_export'];

    public function id(): string
    {
        return 'engine.static-analyzer';
    }

    public function analyze(string $code): AnalysisResult
    {
        $this->guard();
        $tokens = token_get_all($code);

        // تشخیص توکن‌آگاه کد PHP (T_OPEN_TAG / T_OPEN_TAG_WITH_ECHO)؛
        // از جستجوی تحت‌اللفظیِ نمادِ تگِ کوتاه پرهیز می‌شود تا در خودِ تحلیل‌گر مثبت‌کاذب نشود.
        $hasOpenTag = false;
        foreach ($tokens as $tok) {
            if (is_array($tok) && ($tok[0] === T_OPEN_TAG || $tok[0] === T_OPEN_TAG_WITH_ECHO)) {
                $hasOpenTag = true;
                break;
            }
        }
        if (!$hasOpenTag) {
            throw new StaticAnalyzerException('input', 'ورودی PHP نیست');
        }

        $violations = [];
        $hasStrictTypes = false;
        $line = 1;

        foreach ($tokens as $tok) {
            if (is_array($tok)) {
                [$id, $text] = $tok;
                $line = $tok[2];

                if ($id === T_EVAL) {
                    $violations[] = ['rule' => 'no-eval', 'message' => 'استفاده از eval ممنوع است', 'line' => $line];
                }
                if ($id === T_EXIT) {
                    $violations[] = ['rule' => 'no-exit', 'message' => 'استفاده از die/exit ممنوع است', 'line' => $line];
                }
                if ($id === T_STRING && in_array($text, self::DEBUG_FUNCS, true)) {
                    $violations[] = ['rule' => 'no-debug-func', 'message' => "تابع دیباگ {$text} ممنوع است", 'line' => $line];
                }
                if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                    if (preg_match('/\b(TODO|FIXME|XXX)\b/i', $text)) {
                        $violations[] = ['rule' => 'no-todo', 'message' => 'نظر TODO/FIXME/XXX یافت شد', 'line' => $line];
                    }
                }
                if ($id === T_STRING && strtolower($text) === 'strict_types') {
                    $hasStrictTypes = true;
                }
            } else {
                // توکن‌های تک‌نویسه‌ای (عملگرها/نشانه‌گذاری)
                if ($tok === '@') {
                    $violations[] = ['rule' => 'no-suppression', 'message' => 'عملگر @ ممنوع است', 'line' => $line];
                }
                $line += substr_count($tok, "\n");
            }
        }

        if (!$hasStrictTypes) {
            $violations[] = ['rule' => 'strict-types', 'message' => 'declare(strict_types=1) مفقود است', 'line' => 1];
        }

        return new AnalysisResult($violations);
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

    // --- LayeringContract (لایهٔ ۲، می‌تواند لایه‌های ۰/۱ بپذیرد) ---

    public function layer(): int
    {
        return LayeringContract::LAYER_TWO;
    }

    public function allowedDependencyLayers(): array
    {
        return [LayeringContract::LAYER_ZERO, LayeringContract::LAYER_ONE];
    }

    public function acceptsDependency(int $targetLayer): bool
    {
        return $targetLayer === LayeringContract::LAYER_ZERO
            || $targetLayer === LayeringContract::LAYER_ONE;
    }

    // --- PhaseContract (فاز ۱۰۴۰: code-quality) ---

    public function bootstrapPhase(): int
    {
        return 1040;
    }

    public function exitGate(): string
    {
        return 'static-analyzer-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 1040;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_CODE_QUALITY;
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
