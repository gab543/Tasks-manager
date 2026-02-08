<?php
class UserController
{
    public static function account($pdo)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ?page=login');
            exit;
        }

        $doneCount = Task::countDone($pdo, $_SESSION['user']['id']);
        require '../views/pages/account.php';
    }

    public static function ranking($pdo)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ?page=login');
            exit;
        }

        $users = User::ranking($pdo);
        require '../views/pages/ranking.php';
    }
}
public static function delete($pdo)
{
    if (!isset($_SESSION['user'])) {
        header('Location: ?page=login');
        exit;
    }

    $sql = "DELETE FROM user WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user']['id']]);

    session_destroy();
    header('Location: ?page=home');
    exit;
}

