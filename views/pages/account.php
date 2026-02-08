<?php
$title = 'Mon compte';
ob_start();
?>
<h2><?= $_SESSION['user']['username'] ?></h2>
<p><?= $_SESSION['user']['email'] ?></p>
<p><?= $_SESSION['user']['created_at'] ?></p>

<form method="post">
    <input type="text" name="title" placeholder="Nouvelle tâche">
    <label><input type="checkbox" name="urgent" value="1">Urgent</label>
    <label><input type="checkbox" name="important" value="1">Important</label>
    <button>Ajouter</button>
</form>

<?php foreach ($tasks as $task): ?>
<div>
    <p><?= $task['title'] ?></p>
    <a href="?page=edit-task&id=<?= $task['id'] ?>">Modifier</a>
</div>
<?php endforeach; ?>

<a href="?page=ranking">Classement</a>
<a href="?page=logout">Déconnexion</a>
<?php
$content = ob_get_clean();
require '../views/layouts/main.php';
<a href="?page=delete-account">Supprimer mon compte</a>
<?php if ($doneCount >= 10): ?>
<span>🏆 Expert</span>
<?php elseif ($doneCount >= 5): ?>
<span>⭐ Confirmé</span>
<?php else: ?>
<span>🌱 Débutant</span>
<?php endif; ?>
