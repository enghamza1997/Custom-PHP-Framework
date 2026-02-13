<?php
namespace App\Http\Middleware;

use App\Core\Request;

final class StartSession
{
    public function handle(Request $request, callable $next): mixed
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $name = getenv('SESSION_NAME') ?: 'app_session';
            session_name($name);
            session_start();
        }
        return $next($request);
    }
}
