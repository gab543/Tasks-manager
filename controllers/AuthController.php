<?php
class AuthController
{
    public static function register($pdo)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (
                preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $_POST['email']) &&
                preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $_POST['password'])
            ) {
                $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
                try {
                    User::create($pdo, $_POST['username'], $_POST['email'], $hash);
                    header('Location: ?page=login');
                    exit;
                } catch (Exception $e) {
                }
            }
        }
        require '../views/auth/register.php';
    }

    public static function login($pdo)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = User::findByCredentials($pdo, $_POST['username'], $_POST['email']);
            if ($user && password_verify($_POST['password'], $user['password'])) {
                $_SESSION['user'] = $user;
                header('Location: ?page=account');
                exit;
            }
        }
        require '../views/auth/login.php';
    }

    public static function logout()
    {
        session_destroy();
        header('Location: ?page=home');
        exit;
    }
}
