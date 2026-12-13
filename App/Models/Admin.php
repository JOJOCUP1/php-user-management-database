<?php
namespace App\Models;

use App\Core\AbstractUser;
use App\Core\AuthInterface;
use App\Core\LoggerTrait;

class Admin extends AbstractUser implements AuthInterface {

    use LoggerTrait;

    public function userRole() {
        return "Admin";
    }

    public function login($email, $password) {
        // Password is already verified by AuthService before this is called
        $_SESSION['user_id']    = $this->id;
        $_SESSION['user_name']  = $this->name;
        $_SESSION['user_email'] = $this->email;
        $_SESSION['user_role']  = $this->userRole();
        $this->logActivity("Admin '{$this->name}' (ID: {$this->id}) logged in.");
        return true;
    }

    public function logout() {
        $this->logActivity("Admin '{$this->name}' logged out.");
        session_unset();
        session_destroy();
    }
}
