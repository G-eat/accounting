<?php

use Core\Router;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ExpenseController;
use App\Controllers\ReportController;

// Login & Registration
Router::get('/register', [AuthController::class, 'showRegister']);
Router::post('/register', [AuthController::class, 'register']);
Router::get('/login', [AuthController::class, 'showLogin']);
Router::post('/login', [AuthController::class, 'login']);
Router::get('/logout', [AuthController::class, 'logout']);

// Categories
Router::get('/categories', [CategoryController::class, 'index']);
Router::get('/categories/create', [CategoryController::class, 'create']);
Router::post('/categories', [CategoryController::class, 'store']);
Router::get('/categories/edit/{id}', [CategoryController::class, 'edit']);
Router::post('/categories/update/{id}', [CategoryController::class, 'update']);
Router::get('/categories/delete/{id}', [CategoryController::class, 'delete']);

// Expenses
Router::get('/', [ExpenseController::class, 'index']);
Router::get('/expenses', [ExpenseController::class, 'index']);
Router::get('/expenses/create', [ExpenseController::class, 'create']);
Router::post('/expenses', [ExpenseController::class, 'store']);
Router::get('/expenses/edit/{id}', [ExpenseController::class, 'edit']);
Router::post('/expenses/update/{id}', [ExpenseController::class, 'update']);
Router::get('/expenses/delete/{id}', [ExpenseController::class, 'delete']);

// Reports
Router::get('/reports', [ReportController::class, 'index']);
Router::get('/reports/download-pdf', [ReportController::class, 'downloadPdf']);

