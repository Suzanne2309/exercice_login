<?php session_start();?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
</head>
<body>

    <?php
    //Si je suis connecté
    if(isset($_SESSION["user"])) { ?>
        <a href="traitement.php?action=logout">Se déconnecter</a>
        <a href="home.php">Accueil</a>
    <?php } ?>

    <h1>Mon profil</h1>

    <?php
    if(isset($_SESSION["user"])) {
        $infosSession = $_SESSION["user"];
    }
    ?>

    <p>Pseudo : <?= $infosSession["pseudo"] ?></p>
    <p>Email : <?= $infosSession["email"] ?></p>
</body>
</html>