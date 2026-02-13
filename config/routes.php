<?php

use App\Http\Controllers\HomeController;

return [
  'GET' => [
    '/' => [HomeController::class, 'index'],
  ],
  'POST' => [
    // مثال: '/login' => [AuthController::class, 'login'],
  ],
];
