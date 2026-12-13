<?php
namespace App\Services;

use App\Core\Database;
use App\Models\Admin;
use App\Models\RegularUser;

class AuthService {

    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getPdo();
    }

    // Find user in DB, verify password, return user object or null
    public function authenticate($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null; // email not found
        }

        if (!password_verify($password, $row['password'])) {
            return null; // wrong password
        }

        // Build the right object based on role stored in DB
        if ($row['role'] === 'Admin') {
            $user = new Admin($row['name'], $row['email'], $row['password'], $row['id']);
        } else {
            $user = new RegularUser($row['name'], $row['email'], $row['password'], $row['id']);
        }

        $user->login($email, $password);
        return $user;
    }

    // Register a new user (always Regular User by default)
    public function register($name, $email, $password) {
        // Check if email already taken
        $check = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            return false; // duplicate email
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt   = $this->pdo->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'Regular User')"
        );
        return $stmt->execute([$name, $email, $hashed]);
    }
}
