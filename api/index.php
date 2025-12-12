<?php

use Slim\Factory\AppFactory;

require_once __DIR__. '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

header('Content-Type: application/json');

$app = AppFactory::create();
(require_once __DIR__.'/src/routes/Routes.php')($app);
$app->run();
