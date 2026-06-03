<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'libs/Router.php';
require_once 'libs/Controller.php';
require_once 'libs/View.php';
require_once 'libs/Session.php';

$router = new Router();
$router->run();