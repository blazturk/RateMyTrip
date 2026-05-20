<?php

$request = str_replace('/travel_planner', '', $_SERVER['REQUEST_URI']);
$request = explode('?', $request)[0];
$viewDir = '/views/';
define('BASE_URL', '/travel_planner');


switch ($request) {
    case '':
    case '/':
        require __DIR__ . $viewDir . 'home.php';
        break;

    case '/login':
        require __DIR__ . $viewDir . 'login.php';
        break;

    case '/register':
        require __DIR__ . $viewDir . 'register.php';
        break;

    case '/logout':
        require __DIR__ . $viewDir . 'logout.php';
        break;

    case '/plan':
        require __DIR__ . $viewDir . 'plan.php';
        break;

    case '/plan/all':
        require __DIR__ . $viewDir . 'all_plans.php';
        break;

    case '/plan/add':
        require __DIR__ . $viewDir . 'add_plan.php';
        break;

    case '/plan/edit':
        require __DIR__ . $viewDir . 'edit_plan.php';
        break;

    case '/plan/my':
        require __DIR__ . $viewDir . 'my_plans.php';
        break;

    case '/plan/favourites':
        require __DIR__ . $viewDir . 'favourited_plans.php';
        break;

    case '/api/search':
        require __DIR__ . $viewDir . 'search.php';
        break;
}