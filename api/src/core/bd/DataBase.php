<?php

namespace api\core\bd;

use PDO;

class Database{
    private static ?PDO $instance = null;
    
    public static function getConnection(){
         if(!self::$instance){
            $host = $_ENV['DB_HOST'];
            $dbname = $_ENV['DB_NAME'];
            $user = $_ENV['DB_USER'];
            $password = $_ENV['DB_PASS']; 

        self::$instance = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4", 
                $user, 
                $password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }
       return self::$instance;
    }
}