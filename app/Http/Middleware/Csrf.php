<?php
namespace App\Http\Middleware;

use App\Core\Request;
use App\Core\Response;

final class Csrf
{
    public function handle(Request $request, callable $next): mixed
    {
        $key = getenv('CSRF_KEY') ?: '_token';

        if (empty($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(16));
        }

        if ($request->isPost()) {
            $token = $_POST[$key] ?? '';
            if (!hash_equals((string)$_SESSION[$key], (string)$token)) {
                Response::text('CSRF token mismatch', 419);
            }
        }

        return $next($request);
    }
}
