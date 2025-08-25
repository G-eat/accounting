<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Category;
use App\Controllers\Interfaces\CategoryControllerInterface;

class CategoryController extends Controller implements CategoryControllerInterface {
    private Category $category;
    private string $userEmail;

    public function __construct() {
        $this->category = new Category();
        $this->auth();
        $this->userEmail = $_SESSION['user_email'];
    }

    public function index() {
        try {
            $userId = $this->getUserId();
            $categories = $this->category->allByUser($userId);
            $this->view('categories/index', ['categories' => $categories]);
        } catch (\Throwable $e) {
            $this->view('categories/index', ['error' => 'Failed to load categories.']);
        }
    }

    public function create() {
        $this->view('categories/create');
    }

    public function store() {
        $name = $_POST['name'] ?? null;
        if (!$name) {
            $error = "Category name is required";
            $this->view('categories/create', ['error' => $error]);
            return;
        }

        try {
            $userId = $this->getUserId();
            $this->category->create($userId, $name);

            $redirect = $_POST['redirect'] ?? '/categories';
            header("Location: $redirect");
            exit;
        } catch (\Throwable $e) {
            $this->view('categories/create', ['error' => 'Failed to create category.']);
        }
    }


    public function edit($id) {
        try {
            $userId = $this->getUserId();
            $category = $this->category->find($id, $userId);
            if (!$category) {
                echo "Category not found";
                return;
            }
            $this->view('categories/edit', ['category' => $category]);
        } catch (\Throwable $e) {
            echo "Failed to load category.";
        }
    }

    public function update($id) {
        $name = $_POST['name'] ?? null;
        if (!$name) {
            echo "Category name is required";
            return;
        }

        try {
            $userId = $this->getUserId();
            $this->category->update($id, $name, $userId);
            header("Location: /categories");
            exit;
        } catch (\Throwable $e) {
            echo "Failed to update category.";
        }
    }

    public function delete($id) {
        try {
            $userId = $this->getUserId();
            $this->category->delete($id, $userId);
            header("Location: /categories");
            exit;
        } catch (\Throwable $e) {
            echo "Failed to delete category.";
        }
    }

    private function getUserId() {
        try {
            $userModel = new \App\Models\User();
            $user = $userModel->findByEmail($this->userEmail);
            if (!$user || !isset($user['id'])) {
                throw new \Exception('User not found');
            }
            return $user['id'];
        } catch (\Throwable $e) {
            header('Location: /login');
            exit;
        }
    }
}
