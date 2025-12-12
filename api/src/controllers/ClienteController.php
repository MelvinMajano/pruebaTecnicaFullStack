<?php

namespace api\controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\RequestInterface as Request;
use api\models\ClienteModel;

class ClienteController {

    public function getAllClientes(Request $req, Response $res){
        $clientes = ClienteModel::getallClient();
        $res->getBody()->write(json_encode([
            'success'=> true,
            'data'=>$clientes
        ]));
        return $res->withStatus(200);
    }

    public function createClientes(Request $req, Response $res){
        $data = json_encode($req->getBody(),true);
        ClienteModel::createClient($data);
    }

    public function putClientesbyId(Request $req, Response $res, ){

    }

    public function deleteClientesbyId(Request $req, Response $res, ){

    }

    public function filterClientesbyName(Request $req, Response $res, ){

    }

    public function filterClientesbyEmail(Request $req, Response $res, ){

    }
}