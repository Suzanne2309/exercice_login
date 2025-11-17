<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>

    <?php
    //Si je suis connecté
    if(isset($_SESSION["user"])) { ?>
        <a href="traitement.php?action=logout">Se déconnecter</a>
        <a href="traitement.php?action=profil">Mon profil</a>
    <?php } else { ?>
        <a href="traitement.php?action=login">Se connecter</a>
        <a href="traitement.php?action=register">S'inscrire</a>
    <?php } ?>

    <h1>Accueil</h1>
        <?php
        //var_dump($_SESSION);die; => vide
        if(isset($_SESSION["user"])) {
            echo "<p>Bienvenue ". $_SESSION["user"]["pseudo"] ."</p>";
        }
        ?>

</body>
</html>