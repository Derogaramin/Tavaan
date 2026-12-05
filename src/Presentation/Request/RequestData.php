<?php
declare(strict_types=1);

namespace Tavaan\Presentation\Request;

/**
 * دادهٔ درخواست HTTP — شیء-مقدار غیرقابل‌تغییر.
 *
 * متد در زمان ساخت به حروف بزرگ نرمال می‌شود. path از uri (بدون query-string) استخراج
 * می‌شود. query و header با کلید و پیش‌فرض بازخوانی می‌شوند (header حساس به حروف نیست).
 */
final readonly class RequestData
{
    /**
     * @param string $method   متد HTTP (نرمال‌شده به حروف بزرگ).
     * @param string $uri       مسیر + query-string.
     * @param array<string, mixed> $query  پارامترهای کوئری.
     * @param array<string, string> $headers هدرها.
     */
    public function __construct(
        public readonly string $method,
        public readonly string $uri,
        public readonly array $query = [],
        public readonly array $headers = [],
    ) {
    }

    /** مسیر خالص (بدون query-string). */
    public function path(): string
    {
        $pos = strpos($this->uri, '?');
        return $pos !== false ? substr($this->uri, 0, $pos) : $this->uri;
    }

    /** بازخوانی پارامتر کوئری با پیش‌فرض. */
    public function query(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->query) ? $this->query[$key] : $default;
    }

    /** بازخوانی هدر (حساس به حروف نیست). */
    public function header(string $key, string $default = ''): string
    {
        $lower = strtolower($key);
        foreach ($this->headers as $name => $value) {
            if (strtolower((string) $name) === $lower) {
                return (string) $value;
            }
        }
        return $default;
    }
}
