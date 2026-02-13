<?php
namespace App\Http\Controllers;

use App\Core\Request;
use App\Core\View;

final class HomeController
{
    public function index(Request $request): void
    {
        $csrfKey = getenv('CSRF_KEY') ?: '_token';
        $csrf = $_SESSION[$csrfKey] ?? '';

        View::render('home.index', [
            'title' => 'Mini Framework Running Successfully',
            'csrfKey' => $csrfKey,
            'csrf' => $csrf,
        ]);
    }
}
