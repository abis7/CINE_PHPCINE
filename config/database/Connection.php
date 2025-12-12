<?php

namespace Config\database;

use PDO;
use PDOException;

class Connection
{
    private static $host = "localhost";
    private static $db_name = "movies_db";
    private static $username = "postgres";
    private static $password = "postgres";
    private static $port = "5432";

    public static function connection()
    {
        try {
            $conn = new PDO(
                "pgsql:host=" . self::$host . 
                ";port=" . self::$port . 
                ";dbname=" . self::$db_name, 
                self::$username, 
                self::$password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e) {
            return null;
        }
    }
}
