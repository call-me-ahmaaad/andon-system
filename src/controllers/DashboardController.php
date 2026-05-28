<?php

namespace App\Controllers;

class DashboardController
{
    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /login');
            exit();
        }

        require __DIR__ . '/../../views/content/index.php';
    }
}