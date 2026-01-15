<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function loginForm() {
        if (isset($_SESSION['user_id'])) $this->redirect('/dashboard');
        return $this->view('auth/login');
    }

    public function login() {
        $userModel = new User();
        $user = $userModel->findByEmail($_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $this->redirect('/dashboard');
        } else {
            $_SESSION['error'] = "Invalid credentials";
            $this->redirect('/login');
        }
    }

    public function registerForm() {
        if (isset($_SESSION['user_id'])) $this->redirect('/dashboard');
        return $this->view('auth/register');
    }

    public function register() {
        $userModel = new User();
        $userModel->create($_POST);
        $this->redirect('/login');
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }
}
