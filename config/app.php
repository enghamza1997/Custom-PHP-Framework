<?php
return [
  'name' => getenv('APP_NAME') ?: 'My App',
  'debug' => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),
  'base_url' => getenv('APP_BASE_URL') ?: '',
];
