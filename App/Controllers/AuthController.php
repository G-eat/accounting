<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    private User $user;
    private ?string $errorMessage = null;

    public function __construct() {
        $this->user = new User();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showRegister($error = null) {
        $this->guest();

        $this->view('auth/register', ['error' => $error]);
    }

    public function register() {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$this->validateRegister($name, $email, $password)) {
            return $this->showRegister($this->errorMessage);
        }

        if ($this->user->findByEmail($email)) {
            return $this->showRegister("Email already exists.");
        }

        $id = $this->user->create($name, $email, $password);
        echo "User registered successfully with ID $id";
        header("Location: /login");
        exit;
    }

    private function validateRegister(string $name, string $email, string $password): bool
    {
        // Basic required validation
        if (!$name || !$email || !$password) {
            $this->errorMessage = "All fields are required.";
            return false;
        }

        // Name min 3 characters
        if (strlen($name) < 3) {
            $this->errorMessage = "Name must be at least 3 characters long.";
            return false;
        }

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errorMessage = "Invalid email format.";
            return false;
        }

        // Password min 6 characters
        if (strlen($password) < 6) {
            $this->errorMessage = "Password must be at least 6 characters long.";
            return false;
        }

        return true;
    }

    public function showLogin($error = null) {
        $this->guest();
        
        $this->view('auth/login', ['error' => $error]);
    }

    public function login() {
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        if (!$email || !$password) {
            return $this->showLogin("Email and password are required.");
        }

        if ($this->user->verifyPassword($email, $password)) {
            $_SESSION['user_email'] = $email;
            header("Location: /");
            exit;
        } else {
            return $this->showLogin("Invalid credentials.");
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();

        session_start();
        $_SESSION['flash_message'] = "Logged out successfully.";

        header("Location: /login");
        exit;
    }

}
