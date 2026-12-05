<?php
declare(strict_types=1);

namespace Tavaan\Manifest;

use Tavaan\Exception\Manifest\ManifestInvalidException;
use Tavaan\Exception\Manifest\ManifestNotFoundException;

/**
 * خوانش متمرکز و کش‌شدهٔ مانیفست‌ها.
 *
 * مانیفست‌ها از engines/<گروه>/<شماره>-<نام>/manifest.json خوانده می‌شوند.
 * کش بر اساس شناسهٔ مانیفست انجام می‌شود تا هر مانیفست تنها یک‌بار رمزگشایی شود.
 */
final class Reader
{
    /** @var array<string, Manifest> کش بر اساس id */
    private array $cache = [];

    /** @var array<string, string> نگاشت id ← مسیر فایل مانیفست */
    private array $index = [];

    private bool $indexed = false;

    public function __construct(
        private readonly string $enginesDir,
    ) {
    }

    /**
     * خوانش مانیفست از یک مسیر مشخص.
     *
     * @throws ManifestNotFoundException اگر فایل نباشد.
     * @throws ManifestInvalidException اگر JSON یا ساختار نامعتبر باشد.
     */
    public function readFile(string $path): Manifest
    {
        if (!is_file($path)) {
            throw new ManifestNotFoundException($path);
        }
        $raw = @file_get_contents($path);
        if ($raw === false) {
            throw new ManifestNotFoundException($path);
        }
        try {
            /** @var array<string, mixed> $data */
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new ManifestInvalidException($path, 'JSON نامعتبر: ' . $e->getMessage());
        }
        $manifest = Manifest::fromArray($data);
        $this->cache[$manifest->id] = $manifest;
        $this->index[$manifest->id] = $path;
        return $manifest;
    }

    /**
     * خوانش مانیفست بر اساس شناسهٔ یکتا.
     *
     * @throws ManifestNotFoundException اگر مانیفستی با این id نباشد.
     */
    public function readById(string $id): Manifest
    {
        if (isset($this->cache[$id])) {
            return $this->cache[$id];
        }
        if (!$this->indexed) {
            $this->buildIndex();
        }
        if (!isset($this->index[$id])) {
            throw new ManifestNotFoundException($id);
        }
        return $this->readFile($this->index[$id]);
    }

    /**
     * همهٔ شناسه‌های مانیفست موجود.
     *
     * @return list<string>
     */
    public function allIds(): array
    {
        if (!$this->indexed) {
            $this->buildIndex();
        }
        return array_keys($this->index);
    }

    /** بازسازی فهرست نگاشت id ← مسیر با پیمایش دایرکتوری engines. */
    private function buildIndex(): void
    {
        $this->indexed = true;
        if (!is_dir($this->enginesDir)) {
            return;
        }
        $it = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->enginesDir, \FilesystemIterator::SKIP_DOTS),
        );
        foreach ($it as $f) {
            assert($f instanceof \SplFileInfo);
            if (!$f->isFile() || $f->getFilename() !== 'manifest.json') {
                continue;
            }
            $raw = @file_get_contents($f->getPathname());
            if ($raw === false) {
                continue;
            }
            $data = json_decode($raw, true);
            if (is_array($data) && isset($data['id']) && is_string($data['id'])) {
                $this->index[$data['id']] = $f->getPathname();
            }
        }
    }
}
