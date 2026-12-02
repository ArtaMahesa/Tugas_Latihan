<?php
require_once 'DataBase.php';

class User extends database {
    public function __construct() {
        parent::__construct();
    }

    public function getAlluser() {
        $result = $this->conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . " - Name: " . $row['name'] . "<br>";
        }
    }
}