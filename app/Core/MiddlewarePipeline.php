<?php
namespace App\Core;

final class MiddlewarePipeline
{
    /** @var array<class-string> */
    private array $middlewares;

    public function __construct(array $middlewares)
    {
        $this->middlewares = $middlewares;
    }

    public function handle(Request $request, callable $next): mixed
    {
        $handler = array_reduce(
            array_reverse($this->middlewares),
            function ($next, $middlewareClass) {
                return function (Request $request) use ($next, $middlewareClass) {
                    $mw = new $middlewareClass();
                    return $mw->handle($request, $next);
                };
            },
            $next
        );

        return $handler($request);
    }
}
