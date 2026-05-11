<?php session_start();?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Les fournisseurs</title>
        <link rel="stylesheet" type="text/css" href="style.css"/>
    </head>
    <body>
    <?php
        include "include/connexion_bd.php";
        ?>
        <h1>Les fournisseurs</h1>
        <a href="connexion.php">Déconnexion</a>
        <a href="commandes.php">Voir les commandes</a>
        <?php
        if($_SESSION["start"]=="start")
        {
            function afficherFourni($nom, $contactPre, $contactNom, $email)
            {
                echo"
                <tr>
                <td>$nom</td>
                <td>$contactPre $contactNom</td>
                <td>$email</td>
                </tr>
                ";
            }
            try{
                $requete = "SELECT societe, nomContact, prenomContact, email from tblfournisseurs";
                $reponce = $con->query($requete);
                $tabFourni = $reponce->fetchALL (PDO::FETCH_ASSOC);
                echo"
                <table>
                <tr>
                <th>Nom Du fournisseur</th>
                <th>Contact</th>
                <th>Couriel</th>
                </tr>
                ";
                foreach($tabFourni as $fourni){
                    afficherFourni($fourni["societe"], $fourni["prenomContact"], $fourni["nomContact"], $fourni["email"],);
                }
                echo"</table>";

            }catch(PDOException $e)
            {
                echo $e->getMessage();
            }

        }else{
            header("Location: connexion.php");
        }


        ?>
    </body>
</html>