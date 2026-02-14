<?php
namespace App\controllers;

use App\View;
use Container\Dic;
use Helper\Build\Database;

class CategoryController extends Controller
{
    public function __construct()
    {
        if (!\Container\Dic::get(\Service\AuthService::class)->isAdmin()) {
            \Container\Dic::get(Controller::class)->redirect('/');
        }
    }
    public function index()
    {
        $cats = Dic::get(Database::class)->query("SELECT id, name FROM categories")->fetchAll();
        View::view('admin.categories.index', compact('cats'));
    }

    public function create()
    {
        View::view('admin.categories.create');
    }

    public function store()
    {
        $name = $this->sanitaze($_POST['name'] ?? '');
        if (empty($name)) { $errors = ['Le nom est requis']; View::view('admin.categories.create', compact('errors')); return; }
        Dic::get(Database::class)->prepare("INSERT INTO categories (name) VALUES (?)", [$name]);
        $this->redirect('/admin/categories');
    }

    public function edit($id)
    {
        $cat = Dic::get(Database::class)->prepare("SELECT * FROM categories WHERE id = ?", [(int)$id['id']])->fetch();
        View::view('admin.categories.edit', ['cat'=>$cat]);
    }

    public function update($id)
    {
        $name = $this->sanitaze($_POST['name'] ?? '');
        if (empty($name)) { $errors = ['Le nom est requis']; $cat = ['id'=>$id]; View::view('admin.categories.edit', compact('errors','cat')); return; }
        Dic::get(Database::class)->prepare("UPDATE categories SET name = ? WHERE id = ?", [$name, (int)$id['id']]);
        $this->redirect('/admin/categories');
    }

    public function delete($id)
    {
        Dic::get(Database::class)->prepare("DELETE FROM categories WHERE id = ?", [(int)$id['id']]);
        $this->redirect('/admin/categories');
    }
}
