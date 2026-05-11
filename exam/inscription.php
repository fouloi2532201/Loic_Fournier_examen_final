<?php session_start();?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Inscription</title>
        <link rel="stylesheet" type="text/css" href="style.css"/>
    </head>
    <body>
    <?php
        include "include/connexion_bd.php";
        ?>
        <h1>Inscription</h1>
        <form method="POST" action="actions/action_inscription.php">
            <label>Utilisateur : <input type="text" id="users" name="users" maxlength="30" required></label>
            <label>Mot de passe : <input type="password" id="password" name="password" required maxlength="255"></label>
            <label>Fonction : <input type="text" id="fonction" name="fonction"required maxlength="25"></label>
            <input type="submit" value="S'inscrire"></input>
        </form>
        <a href="connexion.php">Connexion</a>
    </body>
</html>