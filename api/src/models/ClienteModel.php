<?php

namespace api\models;

use api\core\bd\Database;

class ClienteModel{
    public static function getallClient(){
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM clientes");
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function createClient($data){
        $db = Database::getConnection();
        try{
            $db->beginTransaction();
            $stmt = $db->prepare("INSERT INTO paises (nombre) VALUES (?)");
            $stmt->execute([$data['pais']]);
            
            $stmt = $db->prepare("INSERT INTO clientes (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)");
            $stmt->execute(['nombre', 'apellido', 'email', 'telefono']);

            $db->commit();
            return true;
        }catch(\PDOException $e){
            $db->rollback();
            throw new \Exception("Error: " . $e->getMessage());
        }
    }

    public static function putClienteByID($id, $data){
    
    }

    public static function deleteClienteByID($id){

    }

    public static function getClienteByName($nombre){
        
    }

    public static function getClienteByEmail($email){
       
    }
}