<?php
namespace Lopee\MvcCoude\controllers;

use Lopee\MvcCoude\model\User;

class UserController {
    public function dashboard() {
        $this->ensureAuth();
        $userModel = new User();
        $users = $userModel->getAll();
        view('dashboard', ['users' => $users]);
    }

    public function showEdit() {
        $this->ensureAuth();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            return redirect('/dashboard');
        }

        $userModel = new User();
        $user = $userModel->getById($id);

        if (!$user) {
            return redirect('/dashboard');
        }

        view('edit', ['user' => $user]);
    }

    public function update() {
        $this->ensureAuth();
        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';

        if ($id && !empty($name) && !empty($email)) {
            $userModel = new User();
            $userModel->update($id, $name, $email);
        }
        return redirect('/dashboard');
    }

    public function delete() {
        $this->ensureAuth();
        $id = $_POST['id'] ?? null;

        if ($id) {
            $userModel = new User();
            $userModel->delete($id);
            if ($id == $_SESSION['user_id']) {
                return redirect('/logout');
            }
        }
        return redirect('/dashboard');
    }

    private function ensureAuth() {
        if (!isset($_SESSION['user_id'])) {
            redirect('/login');
        }
    }
}
