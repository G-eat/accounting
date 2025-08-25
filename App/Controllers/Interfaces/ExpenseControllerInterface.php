<?php
namespace App\Controllers\Interfaces;

interface ExpenseControllerInterface
{
    public function index();
    public function create($error = null);
    public function store();
    public function edit($id, $error = null);
    public function update($id);
    public function delete($id);
}