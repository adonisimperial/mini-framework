<?php

function router() {
    $uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

    $route = [
        '/' => 'controller/index.php',
        '/about' => 'controller/about.php',
        '/contact' => 'controller/contact.php',
    ];

    if (array_key_exists($uri, $route)) {
        require $route[$uri];
    } else {
        abort(404);
    }
}