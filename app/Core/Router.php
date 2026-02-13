<?php
namespace App\Core;

final class Router
{
    public function resolve(Request $request): array
    {
        $routes = Config::get('routes', []);
        $method = $request->method();
        $uri = $request->uri();

        $map = $routes[$method] ?? [];

        if (!isset($map[$uri])) {
            return [null, null, 404];
        }

        return [$map[$uri][0], $map[$uri][1], 200];
    }
}
