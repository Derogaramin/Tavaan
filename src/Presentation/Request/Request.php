<?php
declare(strict_types=1);

namespace Tavaan\Presentation\Request;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\Presentation\RequestException;

/**
 * موتور درخواست (#۳۸) — تجزیهٔ درخواست HTTP.
 *
 * لایهٔ ۱ (پایه؛ ADR-014)، فاز ۵۰۰ (presentation)، گروه presentation، ثابت، حیاتی.
 * کارخانهٔ RequestData: ساخت صریح یا از متغیرهای سراسری.
 */
final class Request extends EngineBase implements RequestContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    public function id(): string
    {
        return 'engine.request';
    }

    public function create(string $method, string $uri, array $query = [], array $headers = []): RequestData
    {
        $this->guard();
        if (trim($method) === '') {
            throw new RequestException('method', 'خالی');
        }
        return new RequestData(strtoupper(trim($method)), $uri, $query, $headers);
    }

    public function fromGlobals(): RequestData
    {
        $this->guard();
        $method = isset($_SERVER['REQUEST_METHOD']) ? (string) $_SERVER['REQUEST_METHOD'] : 'GET';
        $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
        $queryString = isset($_SERVER['QUERY_STRING']) ? (string) $_SERVER['QUERY_STRING'] : '';
        $query = [];
        if ($queryString !== '') {
            parse_str($queryString, $query);
        }
        $headers = function_exists('getallheaders') ? getallheaders() : $this->headersFromServer();
        return new RequestData(strtoupper($method), $uri, $query, $headers);
    }

    /**
     * استخراج هدرها از $_SERVER (وقتی getallheaders در دسترس نیست، مانند CLI).
     *
     * @return array<string, string>
     */
    private function headersFromServer(): array
    {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
                $headers[$name] = (string) $value;
            } elseif (in_array($key, ['CONTENT_TYPE', 'CONTENT_LENGTH'], true)) {
                $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', $key))));
                $headers[$name] = (string) $value;
            }
        }
        return $headers;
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

    // --- LayeringContract (لایهٔ ۱، می‌تواند لایهٔ ۰ بپذیرد) ---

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

    // --- PhaseContract (فاز ۵۰۰: presentation) ---

    public function bootstrapPhase(): int
    {
        return 500;
    }

    public function exitGate(): string
    {
        return 'request-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 500;
    }

    // --- GroupContract ---

    public function group(): string
    {
        return GroupContract::GROUP_PRESENTATION;
    }

    public function isVitalInSurvival(): bool
    {
        return true;
    }

    public function conflictsWith(): array
    {
        return [];
    }
}
