<?php

use App\Controllers\{AuthController, DashboardController};
use App\Repositories\UserRepository;

$auth = new AuthController(new UserRepository($pdo));
$dashboard = new DashboardController();