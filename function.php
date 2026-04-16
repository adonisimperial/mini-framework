<?php

function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';

    die();
}

function abort($code = 404)
{
    http_response_code($code);
    require "{$code}.php";
    die();
}

/*
function isUri($uri)
{
    return parse_url($_SERVER['REQUEST_URI'])['path'] == $uri;
}
*/