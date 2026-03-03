<?php
require_once __DIR__ . '/../header.php';
require_once __DIR__ . '/../connection.php';

class Admin extends Connection
{
    private $connection;
     public function __construct()
    {
        $this->connection = $this->connect();
    }
    public function getUsers()
    {

        $query = "SELECT * FROM users";
        $result = $this->connection->query($query);
        $users = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode(["status" => true, "users" => $users]);
        }
        else {
            echo json_encode(["status" => false, "message" => "No users found"]);
        }
    }
    public function getTransaction()
    {
        $query = "SELECT * FROM transactions";
        $result = $this->connection->query($query);
        $transactions = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $transactions[] = $row;
            }
            echo json_encode(["status" => true, "transactions" => $transactions]);
        } else {
            echo json_encode(["status" => false, "message" => "No transactions found"]);
        }
    }
}