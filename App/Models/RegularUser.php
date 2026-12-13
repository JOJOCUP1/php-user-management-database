<?php
namespace App\Models;

use App\Core\AbstractUser;
use App\Core\AuthInterface;

class RegularUser extends AbstractUser implements AuthInterface {

    public function userRole() {
        return "Regular User";
    }

    public function login($email, $password) {
        $_SESSION['user_id']    = $this->id;
        $_SESSION['user_name']  = $this->name;
        $_SESSION['user_email'] = $this->email;
        $_SESSION['user_role']  = $this->userRole();
        return true;
    }

    public function logout() {
        session_unset();
        session_destroy();
    }
}
