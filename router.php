<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/admin' || $uri === '/admin/') {
    require __DIR__ . '/admin.html';
    return true;
}

if ($uri === '/about' || $uri === '/about/') {
    require __DIR__ . '/about.html';
    return true;
}

if ($uri === '/services' || $uri === '/services/') {
    require __DIR__ . '/services.html';
    return true;
}

if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.html';
    return true;
}

return false;
