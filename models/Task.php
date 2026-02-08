<?php
class Task
{
    public static function create($pdo, $title, $urgent, $important, $userId)
    {
        $sql = "INSERT INTO task (title, is_urgent, is_important, user_id) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $urgent, $important, $userId]);
    }

    public static function getByUser($pdo, $userId)
    {
        $sql = "
            SELECT * FROM task
            WHERE user_id = ?
            ORDER BY 
                is_urgent DESC,
                is_important DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($pdo, $id, $userId)
    {
        $sql = "SELECT * FROM task WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($pdo, $id, $title, $urgent, $important, $done, $userId)
    {
        $sql = "
            UPDATE task 
            SET title = ?, is_urgent = ?, is_important = ?, is_done = ?
            WHERE id = ? AND user_id = ?
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $urgent, $important, $done, $id, $userId]);
    }

    public static function delete($pdo, $id, $userId)
    {
        $sql = "DELETE FROM task WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $userId]);
    }
}
public static function countDone($pdo, $userId)
{
    $sql = "SELECT COUNT(*) FROM task WHERE user_id = ? AND is_done = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}
