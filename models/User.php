<?php
class User
{
    public static function create($pdo, $username, $email, $password)
    {
        $sql = "INSERT INTO user (username, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email, $password]);
    }

    public static function findByCredentials($pdo, $username, $email)
    {
        $sql = "SELECT * FROM user WHERE username = ? AND email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
public static function ranking($pdo)
{
    $sql = "
        SELECT user.username, COUNT(task.id) AS done
        FROM user
        LEFT JOIN task ON user.id = task.user_id AND task.is_done = 1
        GROUP BY user.id
        ORDER BY done DESC
    ";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
