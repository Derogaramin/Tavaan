<?php
declare(strict_types=1);

namespace Tavaan\CodeQuality\StaticAnalyzer;

/**
 * نتیجهٔ تحلیل ایستا — فهرست نقض‌ها (هر نقض: rule/message/line).
 *
 * @phpstan-import-type Violation from StaticAnalyzer
 */
final readonly class AnalysisResult
{
    /**
     * @param list<array{rule:string, message:string, line:int}> $violations
     */
    public function __construct(
        public array $violations = [],
    ) {
    }

    public function count(): int
    {
        return count($this->violations);
    }

    public function hasViolations(): bool
    {
        return $this->violations !== [];
    }

    /** @return list<string> نام قواعد نقض‌شده. */
    public function rules(): array
    {
        return array_column($this->violations, 'rule');
    }
}
