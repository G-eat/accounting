<?php
namespace App\Controllers\Interfaces;

interface CategoryControllerInterface
{
    public function index();
    public function create();
    public function store();
    public function edit($id);
    public function update($id);
    public function delete($id);
}