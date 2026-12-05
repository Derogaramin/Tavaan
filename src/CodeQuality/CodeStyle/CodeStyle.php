<?php
declare(strict_types=1);

namespace Tavaan\CodeQuality\CodeStyle;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\CodeQuality\CodeStyleException;
use Tavaan\CodeQuality\StaticAnalyzer\AnalysisResult;

/**
 * موتور سبک کد (#۹۰) — فرمت‌دهی PSR-12 و اصلاح خودکار.
 *
 * لایهٔ ۲، فاز ۱۰۵۰ (code-quality)، گروه code-quality، ثابت، غیرحیاتی.
 * هم‌گروه Static Analyzer (#۸۹): تحلیل بر اساس خط + اصلاح خودکار.
 */
final class CodeStyle extends EngineBase implements CodeStyleContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    private const MAX_LINE_LENGTH = 120;

    public function id(): string
    {
        return 'engine.code-style';
    }

    public function analyze(string $code): AnalysisResult
    {
        $this->guard();
        if ($code === '') {
            throw new CodeStyleException('input', 'خالی');
        }

        $violations = [];

        // پایان‌خط CRLF
        if (str_contains($code, "\r\n")) {
            $violations[] = ['rule' => 'crlf', 'message' => 'پایان‌خط CRLF (باید LF)', 'line' => 1];
        }

        // خط آخر: باید با \n پایان یابد
        if (!str_ends_with($code, "\n")) {
            $violations[] = ['rule' => 'no-final-newline', 'message' => 'فقدان خط‌آخر', 'line' => 1];
        }

        $lines = explode("\n", str_replace("\r\n", "\n", $code));
        $lineNo = 0;
        foreach ($lines as $line) {
            $lineNo++;
            // طول بیش از حد
            if (strlen($line) > self::MAX_LINE_LENGTH) {
                $violations[] = ['rule' => 'long-line', 'message' => 'طول خط > ۱۲۰', 'line' => $lineNo];
            }
            // فاصلهٔ ته‌خطی
            if (preg_match('/[ \t]+$/', $line)) {
                $violations[] = ['rule' => 'trailing-whitespace', 'message' => 'فاصلهٔ ته‌خطی', 'line' => $lineNo];
            }
            // تورفتگی با تب (PSR-12: ۴ فاصله)
            if (preg_match('/^\t+/', $line)) {
                $violations[] = ['rule' => 'tab-indent', 'message' => 'تورفتگی با تب (باید فاصله)', 'line' => $lineNo];
            }
        }

        return new AnalysisResult($violations);
    }

    public function fix(string $code): string
    {
        $this->guard();
        // CRLF → LF
        $code = str_replace("\r\n", "\n", $code);
        // تب → ۴ فاصله
        $code = str_replace("\t", '    ', $code);
        // حذف فاصلهٔ ته‌خطی (هر خط)
        $lines = explode("\n", $code);
        $lines = array_map(fn (string $l): string => preg_replace('/[ \t]+$/', '', $l), $lines);
        $code = implode("\n", $lines);
        // افزودن خط‌آخر
        if ($code !== '' && !str_ends_with($code, "\n")) {
            $code .= "\n";
        }
        return $code;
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

    // --- PhaseContract (فاز ۱۰۵۰: code-quality) ---

    public function bootstrapPhase(): int
    {
        return 1050;
    }

    public function exitGate(): string
    {
        return 'code-style-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 1050;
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
