<?php


use api\controllers\ClienteController;

return function ($app){
    $app->get('/clientes',[ClienteController::class, 'getAllClientes']);
};