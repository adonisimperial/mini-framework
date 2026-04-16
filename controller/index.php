<?php

$apps = [
    [
        "app_name" => "Facebook",
        "developer" => "Mark Zuckerberg",
        "launch_date" => 2004
    ],
    [
        "app_name" => "Facebook",
        "developer" => "Jack Dorsey",
        "launch_date" => 2006
    ],
    [
        "app_name" => "LinkedIn",
        "developer" => "Reid Hoffman",
        "launch_date" => 2003
    ],
];

/*
$filter = function($apps, $fn) {
    $filtered_app = [];

    foreach ($apps as $key => $app) {
        if ($fn($app)) {
            $filtered_app[$key] = $app;
        }
    }

    return $filtered_app;
};

-- regular anonymous function (lambda)
$filtered_app = $filter($apps, function($app) {
    return $app['launch_date'] < 2005 ;
});

-- using 'use' keyword to import variable from parent scope
$gloria = 2005;
$filtered_app = $filter($apps, function($app) use ($gloria) {
    return $app['launch_date'] < $gloria; ;
});

-- short hand syntax for the lambda above
$gloria = 2005;
$filtered_app = $filter($apps, fn($app) => $app['launch_date'] < $gloria);
*/

$filtered_app = array_filter($apps, function($app) {
    return $app['launch_date'] < 2005 ;
});

require 'views/index.view.php';