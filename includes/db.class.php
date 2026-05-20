<?php
    abstract class Db {
        private static $username = "root";
        private static $password = "";

        private static $dsn = "mysql:host=localhost;dbname=travel_planner;charset=utf8";

        public static $affected_rows;
        
        public static function connect() {
            try {

                $pdo = new PDO(self::$dsn, self::$username, self::$password);

                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            }catch(PDOException $e) {
                error_log(date('Y-m-d H:i:s') . 'DB Error' . $e->getMessage(), 3, "errors.log");
                throw new Exception("Connection failed");

            } 
            return $pdo;
        }

        public static function query($sql, $binding_values = []) {
            try {
                $pdo = self::connect();
                $query = $pdo->prepare($sql);
                $query->execute($binding_values);
                self::$affected_rows = $query->rowCount();
                $query = null; $pdo = null;
            } catch(PDOException $e) {
                error_log(date('Y-m-d H:i:s') . 'DB Error' . $e->getMessage(), 3, "errors.log");
                throw new Exception("Query failed");

            } 
    }
    
    public static function select($sql, $binding_values = []) {
        try {
            $pdo = self::connect();
            $query = $pdo->prepare($sql);
            $query->execute($binding_values);

            $data = $query->fetchAll(PDO::FETCH_ASSOC);
            $query = null; $pdo = null;
            return $data;
        } catch(PDOException $e) {
                error_log(date('Y-m-d H:i:s') . 'DB Error' . $e->getMessage(), 3, "errors.log");
                throw new Exception("Query failed");

            } 

    }
}