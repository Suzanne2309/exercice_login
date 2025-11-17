<?php
session_start();

if(isset($_GET["action"])) {
    switch($_GET["action"]) {
        case "register":

            if(isset($_POST["submit"])) {
                //connexion à la base de données
                $pdo = new PDO("mysql:host=localhost;dbname=php_hash;charset=utf8", "root", "");
                //filtrer la saisie des champs du formulaire d'inscription
                $pseudo = filter_input(INPUT_POST, "pseudo", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL, FILTER_VALIDATE_EMAIL);
                $pass1 = filter_input(INPUT_POST, "pass1", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                $pass2 = filter_input(INPUT_POST, "pass2", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

                if($pseudo && $email && $pass1 && $pass2) {
                
                    $requete = $pdo->prepare("SELECT * FROM user WHERE email = :email");
                    $requete->execute(["email" => $email]);

                    $user = $requete->fetch();
                    //var_dump($user);die; => envoie false
                    //Si l'utilisateur existe
                    if($user) {
                        header("Location: register.php"); exit;
                    } else {
                        //var_dump("L'utilisateur n'existe pas");die; => envoie false
                        //insertion de l'utilisateur en BDD
                        if($pass1 == $pass2 && strlen($pass1) >= 5) {
                            $insertUser = $pdo->prepare("INSERT INTO user (pseudo, password, email) VALUES (:pseudo, :password, :email)");
                            $insertUser->execute([
                                "pseudo" => $pseudo,
                                "password" => password_hash($pass1, PASSWORD_DEFAULT),
                                "email" => $email
                            ]);
                            header("Location: login.php"); exit;
                        } else {
                            //message "Les mots de passe sont pas identiques ou mot de passe trop court !"
                        }

                    }
                } else {
                    //problème de saisie dans les champs de formulaire
                };
            };

            //Par défaut j'affiche le formulaire d'inscription
            header("Location: register.php"); exit;
        break;

        case "login":
            if(isset($_POST["submit"])) {
                //connexion à la base de données
                $pdo = new PDO("mysql:host=localhost;dbname=php_hash;charset=utf8", "root", "");

                $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL, FILTER_VALIDATE_EMAIL);
                $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_FULL_SPECIAL_CHARS);

                //var_dump($password);die; => email et password sont prit en compte
                if($email && $password) {
                    $requete = $pdo->prepare("SELECT * FROM user WHERE email = :email");
                    $requete->execute(["email" => $email]);
                    $user = $requete->fetch();
                    //var_dump($user);die; => Trouve l'utilisateur correspondant
                    //est-ce que l'utilisateur existe ?
                    if($user) {
                        $hash = $user["password"];
                        if(password_verify($password, $hash)) {
                            $_SESSION["user"] = $user;
                            //var_dump($_SESSION["user"]);die;
                            header("Location: home.php");exit;
                        } else {
                            header("Location: login.php");exit;
                            //message: utilisateur inconnue ou mot de passe incorrect
                        }
                    } else {
                            header("Location: login.php");exit;
                            //message: utilisateur inconnue ou mot de passe incorrect
                    }
                }

            }
            //Par défaut j'affiche le formulaire d'inscription
            header("Location: login.php"); exit;
        break;

        case "profil" :
            header("Location: profil.php"); exit;
        break;

        case "logout" :
            unset($_SESSION["user"]);
            header("Location: home.php"); exit;
        break;
    }
}