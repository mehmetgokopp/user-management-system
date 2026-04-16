<?php

namespace App\Services;

use App\Services\Database;

class AuthService {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function login($email, $password) {

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && $password === $user["password"]) {

            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION["user"] = $user;

            return "Login successful ✔ Welcome " . $user["name"];
        }

        return "Invalid email or password ❌";
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();
        return "Logged out";
    }
}