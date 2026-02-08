<?php
$title = 'Classement';
ob_start();
?>
<?php foreach ($users as $user): ?>
<p><?= $user['username'] ?> - <?= $user['done'] ?></p>
<?php endforeach; ?>
<a href="?page=account">Retour</a>
<?php
$content = ob_get_clean();
require '../views/layouts/main.php';
