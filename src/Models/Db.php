<?php

namespace Models;

class Db {

    private $db;

    public function __construct($user, $password, $dbName, $host = '127.0.0.1', $port = 3306, $charset = 'utf8mb4')
    {
        $dsn = "mysql:dbname=$dbName;host=$host;port=$port;charset=$charset";
        try {
            $this->db = new \PDO($dsn, $user, $password);
            $this->db->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die('Ha fallat la connexió: ' . $e->getMessage());
        }
    }

    public function getDb(){
        return $this->db;
    }
}
