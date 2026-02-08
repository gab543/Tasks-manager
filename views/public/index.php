<?php
session_start();

require_once '../config/database.php';
require_once '../models/User.php';
require_once '../models/Task.php';
require_once '../controllers/AuthController.php';
require_once '../controllers/TaskController.php';
require_once '../controllers/UserController.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'register':
        AuthController::register($pdo);
        break;
    case 'login':
        AuthController::login($pdo);
        break;
    case 'logout':
        AuthController::logout();
        break;
    case 'account':
        UserController::account($pdo);
        break;
    case 'edit-task':
        TaskController::edit($pdo);
        break;
    case 'ranking':
        UserController::ranking($pdo);
        break;
    default:
        require '../views/pages/home.php';
}
case 'delete-account':
    UserController::delete($pdo);
    break;
