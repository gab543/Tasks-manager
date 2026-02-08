<?php
$title = 'Modifier tâche';
ob_start();
?>
<form method="post">
    <input type="text" name="title" value="<?= $task['title'] ?>">
    <label><input type="checkbox" name="urgent" value="1" <?= $task['is_urgent'] ? 'checked' : '' ?>>Urgent</label>
    <label><input type="checkbox" name="important" value="1" <?= $task['is_important'] ? 'checked' : '' ?>>Important</label>
    <label><input type="checkbox" name="done" value="1" <?= $task['is_done'] ? 'checked' : '' ?>>Terminée</label>
    <button>Enregistrer</button>
</form>
<?php
$content = ob_get_clean();
require '../views/layouts/main.php';
