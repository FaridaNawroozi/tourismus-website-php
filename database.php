<?php

class DataBase{
    private $connection;
    public function __construct($option = null)
    {
        if($option != null){
            $host = $option['host'];
            $user = $option['user'];
            $pass = $option['pass'];
            $name = $option['name'];
        }
        else{
            global $config;
            $host = $config['db']['host'];
            $user = $config['db']['user'];
            $pass = $config['db']['pass'];
            $name = $config['db']['name'];
        }

        $this->connection = new mysqli($host, $user, $pass , $name);
        if($this->connection->connect_error){
            echo "connection failed : ". $this->connection->connect_error;
        }

        $this->connection->query("SET NAMES 'utf8'");
    }

    public function query($sql){
        $result = $this->connection->query($sql);
        if($result->num_rows == 0){
            return null;
        }

        while ($row = $result->fetch_assoc()){
            $records[] = $row;
        }

        return $records;
    }

    public function single($sql){
        $result = $this->query($sql);
        if($result==null){
            return null;
        }

        return $result[0];
    }

    public function insert($sql){
        $id = $this->connection->query($sql);
        return $id;
    }

    public function inserted_id(){
    	return $this->connection->insert_id;
    }
}