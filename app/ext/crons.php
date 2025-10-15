<?php

use Helpers\Cron;

Cron::register('version', [
  'endpoint' => '/api/server/status',
  'interval' => 60,
  'method'   => 'GET',
  'nobody'   => true,
]);
