<?php
class Connection
{

private $hostname='localhost';
private $userName= 'root';
private $password = '';
private $db = 'bankapp';

public function connect()
{
$connection = new mysqli($this->hostname, $this->userName, $this->password, $this->db);

if($connection->connect_error)
{
   die('Database connection failed: ' . $connection->connect_error);
}
else{
    return $connection;
}


}
}
?>