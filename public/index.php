<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../bootstrap/init.php';

use App\Core\App;

$app = new App();
$app->run();
