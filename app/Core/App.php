<?php
namespace App\Core;

final class App
{
    public function run(): void
    {
        $request = new Request();
        $router  = new Router();

        $pipeline = new MiddlewarePipeline(Config::get('middleware', []));

        $pipeline->handle($request, function (Request $request) use ($router) {
            [$class, $method, $status] = $router->resolve($request);

            if ($status === 404) {
                http_response_code(404);
                $viewFile = __DIR__ . '/../Views/errors/404.php';
                require $viewFile;
                return null;
            }

            $controller = new $class();
            if (!method_exists($controller, $method)) {
                throw new \RuntimeException("Controller method not found: {$class}::{$method}");
            }

            return $controller->$method($request);
        });
    }
}
