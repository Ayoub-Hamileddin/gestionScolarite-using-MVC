<?php

class Connection{
    public static function connectDB(){

        try {
            return new PDO("mysql:host=localhost;dbname=gestionscolarite","root","");
        } catch (PDOException $e) {
            $e->getMessage();
        }
      
    }
}

?>