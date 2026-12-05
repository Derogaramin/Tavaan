<?php
declare(strict_types=1);

namespace Tavaan\Presentation\Request;

use Tavaan\Engine\EngineContract;

/**
 * قرارداد درخواست (#۳۸) — تجزیهٔ درخواست HTTP.
 *
 * کارخانهٔ شیء-مقدار RequestData: ساخت صریح یا از متغیرهای سراسری. حیاتی در حالت
 * بقای نمایش. لایهٔ ۱ (پایه؛ ADR-014) تا گراف وابستگی Router (#۴۱) معتبر بماند.
 */
interface RequestContract extends EngineContract
{
    public const VERSION = '0.0.1';

    /**
     * ساخت صریح یک درخواست.
     *
     * @param array<string, mixed> $query
     * @param array<string, string> $headers
     * @throws \Tavaan\Exception\Presentation\RequestException اگر متد خالی باشد.
     */
    public function create(string $method, string $uri, array $query = [], array $headers = []): RequestData;

    /** ساخت درخواست از متغیرهای سراسری ($_SERVER). */
    public function fromGlobals(): RequestData;
}
