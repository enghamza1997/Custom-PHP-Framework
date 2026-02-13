<?php use App\Core\Helpers; ?>
<div class="card">
  <h2><?= Helpers::e($title ?? 'Home') ?></h2>
  <p>Project skeleton is ready. Next step: migrate your legacy pages one by one.</p>

  <hr>

  <h3>CSRF Token Test</h3>
  <form method="POST" action="/">
    <input type="hidden" name="<?= Helpers::e($csrfKey) ?>" value="<?= Helpers::e($csrf) ?>">
    <button class="btn" type="submit">Submit POST</button>
  </form>
</div>
