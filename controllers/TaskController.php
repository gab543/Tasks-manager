<?php
class TaskController
{
    public static function edit($pdo)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ?page=login');
            exit;
        }

        $task = Task::find($pdo, $_GET['id'], $_SESSION['user']['id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Task::update(
                $pdo,
                $_GET['id'],
                $_POST['title'],
                $_POST['urgent'],
                $_POST['important'],
                $_POST['done'],
                $_SESSION['user']['id']
            );
            header('Location: ?page=account');
            exit;
        }

        require '../views/tasks/edit.php';
    }
}
