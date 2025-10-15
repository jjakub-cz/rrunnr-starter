<?php

use Helpers\Env;

spl_autoload_register(function (string $class) {
    $e = Env::get('APP_NAMESPACE') ?: 'default';
    $prefix = $e.'\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require $path;
    }
});
