<?php
namespace Lopee\MvcCoude\controllers;

use Lopee\MvcCoude\model\User;

class AuthController {
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            return redirect('/dashboard');
        }
        view('login');
    }

    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->login($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            return redirect('/dashboard');
        }

        $error = "E-mail ou senha incorretos.";
        view('login', ['error' => $error]);
    }

    public function showRegister() {
        if (isset($_SESSION['user_id'])) {
            return redirect('/dashboard');
        }
        view('register');
    }

    public function register() {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!empty($name) && !empty($email) && !empty($password)) {
            $userModel = new User();
            $userModel->create($name, $email, $password);
            return redirect('/login');
        }

        $error = "Preencha todos os campos.";
        view('register', ['error' => $error]);
    }

    public function logout() {
        session_destroy();
        return redirect('/login');
    }
}
