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
    public function createUser($name, $email, $password) {
    $shashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $shashedPassword);
    $stmt->execute();
    $stmt->close();
    return $this->conn->insert_id;
}

public function getUserById($email) {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}


public function createUser($name, $email, $password) {
    $shashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $shashedPassword);
    $stmt->execute();
    $stmt->close();
    return $this->conn->insert_id;
}

public function getUserById($email) {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    return $user;
}
}

$user = new User();

$newUserId = $user->createUser("made", "made@example.com", "123");

$user->getAlluser();
