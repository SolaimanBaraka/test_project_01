<?php

class Container extends \Emeset\Container {
    private $db;

    public function __construct($config)
    {
        parent::__construct($config);
        $this->db = $this->Db();
    }

    public function Db(){
        return new \Models\Db(
            $this->config['db']['user'],
            $this->config['db']['password'],
            $this->config['db']['dbname'],
            $this->config['db']['host'],
            $this->config['db']['port'],
            $this->config['db']['charset'] ?? 'utf8mb4'
        );
    }

    public function Item(){
        return new Item(
            $this->db,
        );
    }

    public function Music(){
        return new Music(
            $this->db,
        );
    }
}
