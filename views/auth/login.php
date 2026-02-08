<?php
$title = 'Connexion';
ob_start();
?>
<form method="post">
    <input type="text" name="username" placeholder="Pseudo" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button>Connexion</button>
</form>
<?php
$content = ob_get_clean();
require '../views/layouts/main.php';
