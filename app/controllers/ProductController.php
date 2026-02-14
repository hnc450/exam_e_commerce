<?php
namespace App\controllers;

use App\View;
use Container\Dic;
use Helper\Build\Database;

class ProductController extends Controller
{
    public function __construct()
    {
        if (!\Container\Dic::get(\Service\AuthService::class)->isAdmin()) {
            \Container\Dic::get(Controller::class)->redirect('/');
        }
    }

    public function index()
    {
        $products = Dic::get(Database::class)->query("SELECT p.id, p.name, p.price, c.name as category
         FROM products p INNER JOIN categories c ON p.category_id = c.id")->fetchAll();
        View::view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Dic::get(Database::class)->query("SELECT id, name FROM categories")->fetchAll();
        View::view('admin.products.create', compact('categories'));
    }

    public function store()
    {
        $name = $this->sanitaze($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $description = $this->sanitaze($_POST['description'] ?? '');
        $errors = [];
        if (empty($name)) $errors[] = 'Le nom est requis';
        if ($price <= 0) $errors[] = 'Prix invalide';
        if ($category_id <= 0) $errors[] = 'Catégorie requise';
        // handle image upload
        $imageName = null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['image']['tmp_name'];
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('prod_') . '.' . $ext;
            $targetDir = dirname(__DIR__,3) . '/public/uploads/products';
            if (!is_dir($targetDir)) {
                if (!mkdir($targetDir, 0777, true)) {
                    $errors[] = 'Impossible de créer le dossier d\'uploads.';
                    $imageName = null;
                }
                @chmod($targetDir, 0777);
            } else {
                if (!is_writable($targetDir)) @chmod($targetDir, 0777);
            }
            if ($imageName) {
                $moved = move_uploaded_file($tmp, $targetDir . '/' . $imageName);
                if (!$moved) {
                    $errors[] = 'Échec de l\'enregistrement de l\'image (permissions ou limite PHP).';
                    $imageName = null;
                }
            }
        }

        if (!empty($errors)) { $categories = Dic::get(Database::class)->query("SELECT id, name FROM categories")->fetchAll(); View::view('admin.products.create', compact('errors','categories')); return; }
        Dic::get(Database::class)->prepare("INSERT INTO products(category_id, name, image, description, price) VALUES (?, ?, ?, ?, ?)", [$category_id, $name, $imageName ?? '', $description, $price]);
        $this->redirect('/admin/products');
    }

    public function edit($id)
    {
        $product = Dic::get(Database::class)->prepare("SELECT * FROM products WHERE id = ?", [(int)$id])->fetch();
        $categories = Dic::get(Database::class)->query("SELECT id, name FROM categories")->fetchAll();
        View::view('admin.products.edit', ['product' => $product, 'categories' => $categories]);
    }

    public function update($id)
    {
        $name = $this->sanitaze($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $description = $this->sanitaze($_POST['description'] ?? '');
        $errors = [];
        if (empty($name)) $errors[] = 'Le nom est requis';
        if ($price <= 0) $errors[] = 'Prix invalide';
        if ($category_id <= 0) $errors[] = 'Catégorie requise';
        // handle image upload
        $imageName = null;
        if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['image']['tmp_name'];
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid('prod_') . '.' . $ext;
            $targetDir = dirname(__DIR__,3) . '/public/uploads/products';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            if (!is_writable($targetDir)) @chmod($targetDir, 0777);
            $moved = move_uploaded_file($tmp, $targetDir . '/' . $imageName);
            if (!$moved) {
                $errors[] = 'Échec de l\'enregistrement de l\'image (permissions ou limite PHP).';
                $imageName = null;
            }
        }

        if (!empty($errors)) { $product = compact('id'); $categories = Dic::get(Database::class)->query("SELECT id, name FROM categories")->fetchAll(); View::view('admin.products.edit', compact('errors','product','categories')); return; }
        $intId = (int)$id;
        if ($imageName) {
            Dic::get(Database::class)->prepare("UPDATE products SET category_id = ?, name = ?, image = ?, description = ?, price = ? WHERE id = ?", [$category_id, $name, $imageName, $description, $price, $intId]);
        } else {
            Dic::get(Database::class)->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ? WHERE id = ?", [$category_id, $name, $description, $price, $intId]);
        }
        $this->redirect('/admin/products');
    }

    public function delete($id)
    {
        Dic::get(Database::class)->prepare("DELETE FROM products WHERE id = ?", [(int)$id['id']]);
        $this->redirect('/admin/products');
    }
}
