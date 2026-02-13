<?php use App\Core\Helpers; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= Helpers::e(\App\Core\Config::get('app.name', 'App')) ?></title>
  <link rel="stylesheet" href="/assets/app.css">
</head>
<body>
  <div class="container">
    <div class="topbar">
      <div class="badge"><?= Helpers::e(\App\Core\Config::get('app.name', 'App')) ?></div>
      <a class="btn" href="/">Home</a>
    </div>

    <?php require $viewFile; ?>

  </div>
</body>
</html>
