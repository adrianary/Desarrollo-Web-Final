<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$base = '/finaldw/api-php/public/';

if (strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}


$archivo = __DIR__ . '/' . $uri;

if ($uri !== '' && file_exists($archivo)) {
    return false; 
}

require_once __DIR__ . '/index.php';
