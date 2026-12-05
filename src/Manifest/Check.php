<?php
declare(strict_types=1);

namespace Tavaan\Manifest;

/**
 * اعتبارسنجی معنایی مانیفست.
 *
 * اعتبارسنجی ساختاری/نوعی در Manifest::fromArray انجام می‌شود؛ این کلاس
 * قواعد معنایی را بررسی می‌کند: بازهٔ لایه، ماتریس swappable (min_implementations)،
 * و چرخهٔ وابستگی (نیازمند Reader).
 */
final class Check
{
    /**
     * اعتبارسنجی یک مانیفست.
     *
     * @param Manifest $m      مانیفست.
     * @param Reader|null $reader برای بررسی چرخهٔ وابستگی (اختیاری).
     * @return list<string> کدهای ایراد (MANIFEST_*).
     */
    public function validate(Manifest $m, ?Reader $reader = null): array
    {
        $issues = [];

        if ($m->layer < 0 || $m->layer > 3) {
            $issues[] = 'MANIFEST_LAYER_INVALID';
        }

        // ماتریس swappable: قابل‌تعویض باید ≥۲ پیاده‌سازی داشته باشد؛ ثابت باید ۱.
        if ($m->swappable && $m->minImplementations < 2) {
            $issues[] = 'MANIFEST_MIN_IMPL_INVALID';
        }

        if ($m->auditAspectCount !== Manifest::AUDIT_ASPECT_COUNT) {
            $issues[] = 'MANIFEST_ASPECT_COUNT_INVALID';
        }

        if ($reader !== null) {
            $cycle = $this->detectCycle($m->id, $reader, []);
            if ($cycle !== null) {
                $issues[] = 'MANIFEST_DEPS_CYCLE:' . implode('→', $cycle);
            }
        }

        return $issues;
    }

    /**
     * آیا مانیفست معتبر است (بدون ایراد).
     */
    public function isValid(Manifest $m, ?Reader $reader = null): bool
    {
        return $this->validate($m, $reader) === [];
    }

    /**
     * تشخیص چرخهٔ وابستگی با DFS.
     *
     * @param list<string> $visiting مسیر در حال پیمایش.
     * @return list<string>|null مسیر چرخه در صورت وجود.
     */
    private function detectCycle(string $id, Reader $reader, array $visiting): ?array
    {
        if (in_array($id, $visiting, true)) {
            return [...$visiting, $id];
        }
        try {
            $m = $reader->readById($id);
        } catch (\Throwable) {
            return null; // وابستگی مفقود در Reader/Check جداگانه گزارش می‌شود.
        }
        $visiting[] = $id;
        foreach ($m->dependsOn as $dep) {
            $cycle = $this->detectCycle($dep, $reader, $visiting);
            if ($cycle !== null) {
                return $cycle;
            }
        }
        return null;
    }
}
