<?php
declare(strict_types=1);

namespace Tavaan\Manifest;

use Tavaan\Exception\Manifest\ManifestInvalidException;

/**
 * شیءٔ مقداری مانیفست یک جزء (readonly، PHP 8.2).
 *
 * واحد حقیقتِ ماشین‌خوان برای هر جزء. اعتبارسنجی ساختاری در fromArray انجام
 * می‌شود؛ اعتبارسنجی معنایی (چرخهٔ وابستگی، ماتریس swappable) در Check.
 *
 * @phpstan-type ProfileList list<string>
 * @phpstan-type DependsList list<string>
 */
final readonly class Manifest
{
    public const AUDIT_ASPECT_COUNT = 17;
    public const VERSION = '0.0.1';

    /**
     * @param list<string> $dependsOn  شناسهٔ اجزای وابسته (داخلی).
     * @param list<string> $profile    زیرمجموعهٔ [shared, full]، حداقل یک.
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $persianName,
        public string $contract,
        public int $number,
        public int $layer,
        public ?int $phase,
        public string $group,
        public array $profile,
        public Survival $survival,
        public array $dependsOn,
        public bool $swappable,
        public int $minImplementations,
        public string $auditDocPrefix,
        public int $auditAspectCount,
        public string $version,
    ) {
    }

    /**
     * ساخت مانیفست از آرایهٔ رمزگشایی‌شدهٔ JSON.
     *
     * @param array<string, mixed> $data
     * @throws ManifestInvalidException در صورت نقص ساختاری/نوعی.
     */
    public static function fromArray(array $data): self
    {
        $id = is_string($data['id'] ?? null) ? $data['id'] : null;
        $require = static function (string $key) use ($data, $id): mixed {
            if (!array_key_exists($key, $data)) {
                throw new ManifestInvalidException($id ?? '?', "فیلد «{$key}» مفقود است");
            }
            return $data[$key];
        };

        $id = $require('id');
        if (!is_string($id) || $id === '') {
            throw new ManifestInvalidException('?', 'id باید رشتهٔ ناتهی باشد');
        }

        $profileRaw = $require('profile');
        if (!is_array($profileRaw) || $profileRaw === []) {
            throw new ManifestInvalidException($id, 'profile باید آرایهٔ ناتهی باشد');
        }
        foreach ($profileRaw as $p) {
            if (!is_string($p) || !in_array($p, ['shared', 'full'], true)) {
                throw new ManifestInvalidException($id, 'profile تنها می‌تواند shared/full باشد');
            }
        }

        $survivalRaw = $require('survival');
        $survival = Survival::tryfrom(is_string($survivalRaw) ? $survivalRaw : '');
        if ($survival === null) {
            throw new ManifestInvalidException($id, 'survival باید vital یا non-vital باشد');
        }

        $dependsOn = $data['depends_on'] ?? [];
        if (!is_array($dependsOn)) {
            throw new ManifestInvalidException($id, 'depends_on باید آرایه باشد');
        }

        return new self(
            id: $id,
            name: is_string($data['name'] ?? null) ? $data['name'] : throw new ManifestInvalidException($id, 'name نامعتبر'),
            persianName: is_string($data['persian_name'] ?? null) ? $data['persian_name'] : throw new ManifestInvalidException($id, 'persian_name نامعتبر'),
            contract: is_string($data['contract'] ?? null) ? $data['contract'] : throw new ManifestInvalidException($id, 'contract نامعتبر'),
            number: is_int($data['number'] ?? null) ? $data['number'] : throw new ManifestInvalidException($id, 'number باید صحیح باشد'),
            layer: is_int($data['layer'] ?? null) ? $data['layer'] : throw new ManifestInvalidException($id, 'layer باید صحیح باشد'),
            phase: ($data['phase'] ?? null) === null ? null : (is_int($data['phase']) ? $data['phase'] : throw new ManifestInvalidException($id, 'phase باید صحیح یا null باشد')),
            group: is_string($data['group'] ?? null) ? $data['group'] : throw new ManifestInvalidException($id, 'group نامعتبر'),
            profile: array_values($profileRaw),
            survival: $survival,
            dependsOn: array_values(array_filter($dependsOn, 'is_string')),
            swappable: is_bool($data['swappable'] ?? false) ? $data['swappable'] : throw new ManifestInvalidException($id, 'swappable باید bool باشد'),
            minImplementations: is_int($data['min_implementations'] ?? 1) ? $data['min_implementations'] : throw new ManifestInvalidException($id, 'min_implementations باید صحیح باشد'),
            auditDocPrefix: is_string($data['audit_doc_prefix'] ?? null) ? $data['audit_doc_prefix'] : throw new ManifestInvalidException($id, 'audit_doc_prefix نامعتبر'),
            auditAspectCount: is_int($data['audit_aspect_count'] ?? self::AUDIT_ASPECT_COUNT) ? $data['audit_aspect_count'] : self::AUDIT_ASPECT_COUNT,
            version: is_string($data['version'] ?? null) ? $data['version'] : throw new ManifestInvalidException($id, 'version نامعتبر'),
        );
    }
}
