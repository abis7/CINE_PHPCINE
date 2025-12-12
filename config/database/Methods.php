<?php

namespace Config\database;

use Config\database\Connection as con;
use Exception;
use Throwable;
use PDO;

class Methods
{
    // Método para ejecutar una consulta de varias columnas
    public static function query(Object $sql)
    {
        try {
            $db = con::connection();
            $stmt = $db->prepare($sql->query);
            $stmt->execute($sql->params);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $results = [];
            while ($row = $stmt->fetchObject()) {
                $results[] = $row;
            }
        } catch (Throwable $th) {
            return (object) ["error" => true, "msg" => "error_query", "error_code" => $th->getCode()];
        }
        $db = null;
        return (object) ["error" => false, "msg" => $results];
    }

    // Método para ejecutar una consulta de un solo resultado    
    public static function query_one(Object $obj)
    {
        try {
            $db = con::connection();
            $stmt = $db->prepare($obj->query);
            $stmt->execute($obj->params);
            $stmt->setFetchMode(PDO::FETCH_ASSOC);
            $results = $stmt->fetchObject();
        } catch (Throwable $th) {
            return (object) ["error" => true, "msg" => "error_query_one", "error_code" => $th->getCode()];
        }

        if ($results === false) $results = null;

        $db = null;
        return (object) ["error" => false, "msg" => $results];
    }

    // Método para guardar los datos en la base de datos
    public static function save(Object $obj)
    {
        $array = [];
        try {
            $db = con::connection();
            $stmt = $db->prepare($obj->query);
            $stmt->execute($obj->params);
            $db = null;
            $array = ["error" => false, "msg" => "query_executed"];
        } catch (Throwable $th) {
            return (object) ["error" => true, "msg" => "error_save", "error_code" => $th->getCode()];
        }
        return $array;
    }

    // Método que ejecuta una transacción de consultas
    public static function save_transaction(array $querys)
    {
        try {
            $db = con::connection();
            $db->beginTransaction();
            foreach ($querys as $obj) {
                $stmt = $db->prepare($obj->query);
                $stmt->execute($obj->params);
            }
            $db->commit();
            $db = null;
            $array = ["error" => false, "msg" => "queries_executed"];
        } catch (Throwable $th) {
            if ($db) $db->rollBack();
            $array = (object) ["error" => true, "msg" => "error_save_transaction", "error_code" => $th->getCode()];
        }
        return $array;
    }
}
