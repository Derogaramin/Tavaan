<?php
declare(strict_types=1);

namespace Tavaan\Presentation\Router;

use Tavaan\Engine\EngineBase;
use Tavaan\Engine\Layering\LayeringContract;
use Tavaan\Engine\Bootstrap\PhaseContract;
use Tavaan\Engine\Group\GroupContract;
use Tavaan\Exception\Engine\EngineStateException;
use Tavaan\Exception\Presentation\RouteException;
use Tavaan\Presentation\Request\RequestData;

/**
 * موتور مسیریاب (#۴۱) — مسیریابی پارامتریک + گروه‌بندی.
 *
 * لایهٔ ۲، فاز ۵۳۰ (presentation)، گروه presentation، ثابت، حیاتی.
 * وابسته به Request (#۳۸، لایهٔ ۱): dispatch یک RequestData می‌پذیرد.
 * اولین موتور با وابستگیِ واقعیِ میان‌لایه‌ای (depends_on=["engine.request"]).
 */
final class Router extends EngineBase implements RouterContract, LayeringContract, PhaseContract, GroupContract
{
    public const VERSION = '0.0.1';

    /** @var list<array{method:string, regex:string, names:list<string>, handler:mixed}> */
    private array $routes = [];

    private string $groupPrefix = '';

    public function id(): string
    {
        return 'engine.router';
    }

    public function addRoute(string $method, string $pattern, mixed $handler): self
    {
        $this->guard();
        if (trim($pattern) === '') {
            throw new RouteException($pattern, 'الگوی خالی');
        }
        [$regex, $names] = $this->compilePattern($this->groupPrefix . $pattern);
        $this->routes[] = [
            'method' => strtoupper(trim($method)),
            'regex' => $regex,
            'names' => $names,
            'handler' => $handler,
        ];
        return $this;
    }

    public function prefix(string $prefix, callable $callback): self
    {
        $this->guard();
        $previous = $this->groupPrefix;
        $this->groupPrefix = $previous . $prefix;
        try {
            $callback($this);
        } finally {
            $this->groupPrefix = $previous;
        }
        return $this;
    }

    public function dispatch(RequestData $request): RouteMatch
    {
        $this->guard();
        $path = $request->path();
        $method = $request->method;
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['regex'], $path, $matches)) {
                $params = [];
                foreach ($route['names'] as $i => $name) {
                    $params[$name] = $matches[$i + 1];
                }
                return new RouteMatch(true, $route['handler'], $params, $method, $path);
            }
        }
        return new RouteMatch(false, null, [], $method, $path);
    }

    /**
     * تبدیل الگو به regex + نام پارامترها: /users/{id} → #^/users/([^/]+)$#u ، [id].
     *
     * @return array{0:string, 1:list<string>}
     */
    private function compilePattern(string $pattern): array
    {
        $names = [];
        $regex = preg_replace_callback(
            '/\{([^\/}]+)\}/',
            function (array $m) use (&$names): string {
                $names[] = $m[1];
                return '([^/]+)';
            },
            $pattern
        );
        return ['#^' . $regex . '$#u', $names];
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

    // --- LayeringContract (لایهٔ ۲، می‌تواند لایه‌های ۰/۱ بپذیرد؛ Request در لایهٔ ۱) ---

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

    // --- PhaseContract (فاز ۵۳۰: presentation، پس از Request فاز ۵۰۰) ---

    public function bootstrapPhase(): int
    {
        return 530;
    }

    public function exitGate(): string
    {
        return 'router-ready';
    }

    public function acceptsPhase(int $phase): bool
    {
        return $phase < 530;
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
