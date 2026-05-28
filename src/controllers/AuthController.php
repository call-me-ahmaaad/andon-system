<?php

namespace App\Controllers;

use App\Exceptions\{DatabaseException, AuthException, NotFoundException};
use App\Repositories\UserRepository;

class AuthController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function login()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /');
            exit();
        }

        $username = $_POST['username'];
        $password = $_POST['password'];

        try {
            $user = $this->userRepository->check($username, $password);

            $_SESSION['user'] = $user;
            $_SESSION['success'] = "Successfully login to the system. Welcome officer!";

            header('Location: /');
            exit();
        } catch (AuthException | NotFoundException | DatabaseException $error) {
            $_SESSION['error'] = $error->getMessage();

            header('Location: /login');
            exit();
        }
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        header('Location: /login');
        exit();
    }
}