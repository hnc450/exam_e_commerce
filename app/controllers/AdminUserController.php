<?php
namespace App\controllers;

use App\View;
use Container\Dic;
use Helper\Build\Database;

class AdminUserController extends Controller
{
    public function __construct()
    {
        if (!\Container\Dic::get(\Service\AuthService::class)->isAdmin()) {
            \Container\Dic::get(Controller::class)->redirect('/');
        }
    }
    public function index()
    {
        $users = Dic::get(Database::class)->query("SELECT * FROM users")->fetchAll();
        View::view('admin.users.index', compact('users'));
    }

    public function create()
    {
        View::view('admin.users.create');
    }

    public function store()
    {
        $name = $this->sanitaze($_POST['name'] ?? '');
        $email = $this->sanitaze($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (empty($name)) $errors[] = 'Le nom est requis';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
        if (empty($password) || strlen($password) < 6) $errors[] = 'Mot de passe invalide (>=6)';

        if (!empty($errors)) {
            View::view('admin.users.create', compact('errors'));
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        Dic::get(Database::class)->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())", [$name, $email, $hash]);
        $this->redirect('/admin/users');
    }

    public function edit($id)
    {
        $user = Dic::get(Database::class)->prepare("SELECT id, name, email FROM users WHERE id = ?", [$id])->fetch();
        View::view('admin.users.edit', compact('user'));
    }

    public function update($id)
    {
        $name = $this->sanitaze($_POST['name'] ?? '');
        $email = $this->sanitaze($_POST['email'] ?? '');
        $errors = [];
        if (empty($name)) $errors[] = 'Le nom est requis';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide';
        if (!empty($errors)) { View::view('admin.users.edit', compact('errors','user')); return; }
        Dic::get(Database::class)->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?", [$name, $email, $id]);
        $this->redirect('/admin/users');
    }

    public function delete($id)
    {
        Dic::get(Database::class)->prepare("DELETE FROM users WHERE id = ?", [$id]);
        $this->redirect('/admin/users');
    }
}
