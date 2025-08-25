<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Expense;
use App\Models\Category;
use App\Services\FilterValidationService;
use App\Services\ExpenseValidationService;
use App\Controllers\Interfaces\ExpenseControllerInterface;

class ExpenseController extends Controller implements ExpenseControllerInterface {
    private Expense $expense;
    private Category $category;
    private string $userEmail;
    private FilterValidationService $filterService;
    private ExpenseValidationService $validationService;

    public function __construct() {
        $this->expense = new Expense();
        $this->category = new Category();
        $this->auth();
        $this->userEmail = $_SESSION['user_email'];
        $this->filterService = new FilterValidationService();
        $this->validationService = new ExpenseValidationService();
    }

    public function index() {
        try {
            $userId = $this->getUserId();
            $expenseModel = $this->expense;
            $categories = $this->category->allByUser($userId);

            // Pagination
            $page = max(1, (int)($_GET['page'] ?? 1));
            $limit = 10;
            $offset = ($page - 1) * $limit;

            $filters = $this->filterService->validateFilters($_GET, $userId);
            $expenses = $expenseModel->getFiltered($filters, $limit, $offset);
            $total = $expenseModel->countFiltered($filters);
            $totalPages = ceil($total / $limit);

            $this->view('expenses/index', [
                'expenses' => $expenses,
                'categories' => $categories,
                'filters' => $filters,
                'page' => $page,
                'totalPages' => $totalPages
            ]);
        } catch (\Throwable $e) {
            $this->view('expenses/index', ['error' => 'Failed to load expenses.']);
        }
    }

    public function create($error = null) {
        $userId = $this->getUserId();
        $categories = $this->category->allByUser($userId);

        $this->view('expenses/create', ['categories' => $categories, 'error' => $error]);
    }

    public function store()
    {
        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'description' => $_POST['description'] ?? null,
            'amount'      => $_POST['amount'] ?? null,
            'date'        => $_POST['date'] ?? null,
        ];

        // validate inputs
        $errors = $this->validationService->validate($data);

        if (!empty($errors)) {
            $this->create(implode('<br>', $errors));
            return;
        }

        try {
            // save expense if no errors
            $userId = $this->getUserId();
            $this->expense->create($userId, $data['category_id'], $data['description'], $data['amount'], $data['date']);

            header("Location: /expenses");
            exit;
        } catch (\Throwable $e) {
            $this->create('Failed to save expense.');
        }
    }

    public function edit($id, $error = null) {
        try {
            $userId = $this->getUserId();
            $expense = $this->expense->find($id, $userId);
            if (!$expense) {
                echo "Expense not found";
                return;
            }

            $categories = $this->category->allByUser($userId);

            $this->view('expenses/edit', ['expense' => $expense, 'categories' => $categories, 'error' => $error]);
        } catch (\Throwable $e) {
            echo "Failed to load expense.";
        }
    }

    public function update($id)
    {
        $userId = $this->getUserId();
        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'description' => $_POST['description'] ?? null,
            'amount'      => $_POST['amount'] ?? null,
            'date'        => $_POST['date'] ?? null,
        ];

        // validate input
        $errors = $this->validationService->validate($data);

        if (!empty($errors)) {
            try {
                $expense = $this->expense->find($id, $userId);
                if (!$expense) {
                    echo "Expense not found";
                    return;
                }

                $categories = $this->category->allByUser($userId);
                $this->view('expenses/edit', [
                    'expense'    => $expense,
                    'categories' => $categories,
                    'error'      => implode('<br>', $errors),
                ]);
            } catch (\Throwable $e) {
                echo "Failed to load expense.";
            }
            return;
        }

        try {
            // update expense if valid
            $this->expense->update($id, $data['category_id'], $data['description'], $data['amount'], $data['date'], $userId );

            header("Location: /expenses");
            exit;
        } catch (\Throwable $e) {
            $this->edit($id, 'Failed to update expense.');
        }
    }

    public function delete($id) {
        try {
            $userId = $this->getUserId();
            $this->expense->delete($id, $userId);

            // Redirect back to previous page
            $redirect = $_GET['redirect'] ?? '/expenses';
            header("Location: $redirect");
            exit;
        } catch (\Throwable $e) {
            echo "Failed to delete expense.";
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
