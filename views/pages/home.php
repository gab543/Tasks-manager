<?php
$title = 'Accueil';
ob_start();
?>
<h1>Matrice d’Eisenhower</h1>
<img src="illustration.svg">
<a href="?page=register">Inscription</a>
<a href="?page=login">Connexion</a>
<?php
$content = ob_get_clean();
require '../views/layouts/main.php';
