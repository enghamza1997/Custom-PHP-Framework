<?php

use App\Http\Middleware\StartSession;
use App\Http\Middleware\Csrf;
// use App\Http\Middleware\Auth;

return [
  // Global middleware for every request (ordered)
  StartSession::class,

  // CSRF for POST requests
  Csrf::class,

  // Auth (turn on after you add your login)
  // Auth::class,
];
