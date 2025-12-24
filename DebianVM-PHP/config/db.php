<?php

class Database {

    public static function connect() {
        $user = "phpuser";
        $password = "admin";

        try {
            $db = new PDO('mysql:host=localhost;dbname=proyecto_debian;charset=utf8mb4', $user, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $db;

        } catch (PDOException $err) {
            die("Error de conexion: " . $err->getMessage());
        }
    }
}