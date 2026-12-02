<?php

require_once 'database.php';

class user extends database {
    public function __construcrt() {
        parent::__construct();
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . " - Name: " . $row['nama'] . "<br>";
        }
     }
     public function createUser($nama, $email, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $email, $hashedPassword);
    $stmt->execute();
    $stmt->close();
    return $this->conn->insert_id;
    }

}



$user = new user();

// Create a new user
$newUserId = $user->createUser("mahesa", "hes@example.com", "password123");

//Display all users
$user->getAllUsers();