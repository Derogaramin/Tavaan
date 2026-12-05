<?php
declare(strict_types=1);

namespace Tavaan\Io\Stream;

use Tavaan\Exception\Io\IoWriteException;

/**
 * پوشش شیء‌گرا برای یک منبع جریان (resource) PHP.
 *
 * چون PHP اجازهٔ type-hint برای `resource` نمی‌دهد، این کلاس منبع را درون
 * خود می‌پوشاند و متدهای typed فراهم می‌کند. در destruct خودکار بسته می‌شود.
 */
final class StreamHandle
{
    /** @var resource|null */
    private mixed $resource;

    /** @param resource $resource */
    public function __construct(mixed $resource)
    {
        if (!is_resource($resource)) {
            throw new IoWriteException('(stream)', 'منبع جریان نامعتبر است');
        }
        $this->resource = $resource;
    }

    /**
     * خواندن تا length بایت.
     */
    public function read(int $length): string
    {
        if ($this->resource === null) {
            return '';
        }
        $data = @fread($this->resource, $length);
        return $data === false ? '' : $data;
    }

    /**
     * نوشتن داده و بازگرداندن تعداد بایت نوشته‌شده.
     */
    public function write(string $data): int
    {
        if ($this->resource === null) {
            return 0;
        }
        $written = @fwrite($this->resource, $data);
        return $written === false ? 0 : $written;
    }

    /**
     * آیا به پایان جریان رسیده است.
     */
    public function eof(): bool
    {
        return $this->resource === null || @feof($this->resource);
    }

    /**
     * بستن جریان.
     */
    public function close(): void
    {
        if (is_resource($this->resource)) {
            @fclose($this->resource);
        }
        $this->resource = null;
    }

    public function __destruct()
    {
        $this->close();
    }
}
