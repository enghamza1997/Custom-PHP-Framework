<?php
namespace App\Http\Middleware;

use App\Core\Request;
use App\Core\Response;

final class Auth
{
    public function handle(Request $request, callable $next): mixed
    {
        // Example auth check
        if (empty($_SESSION['user_id'])) {
            Response::redirect('/login');
        }
        return $next($request);
    }
}
