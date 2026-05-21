<?php

class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "hospital_db";

    public $connection;

    public function connect()
    {
        $this->connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        // Check connection
        if ($this->connection->connect_error) {

            http_response_code(500);

            die(json_encode([
                "status" => false,
                "message" => "Database Connection Failed",
                "error" => $this->connection->connect_error
            ]));
        }

        return $this->connection;
    }
}