<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

if ($uri !== '/' && is_file(__DIR__ . '/public' . $uri) && !str_ends_with($uri, '.php')) {
    return false;
}

require __DIR__ . '/public/index.php';