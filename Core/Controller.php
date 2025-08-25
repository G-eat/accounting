<?php
namespace Core;

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        require "app/Views/$view.php";
    }

    protected function auth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_email'])) {
            header("Location: /login");
            exit;
        }
    }

    protected function guest() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['user_email'])) {
            header("Location: /");
            exit;
        }
    }

}
