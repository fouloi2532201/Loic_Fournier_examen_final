<?php session_start();?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Les commandes</title>
        <link rel="stylesheet" type="text/css" href="style.css"/>
    </head>
    <body>
        <?php
        include "include/connexion_bd.php";
        ?>
        <h1>Les commandes</h1>
        <a href="connexion.php">Déconnexion</a>
        <a href="fournisseurs.php">Voir les fournisseurs</a>

        <?php
        if($_SESSION["start"]=="start")
        {
            function afficherFourni($DateCommande, $DateExpedition, $FraisExpedition)
            {
                echo"
                <tr>
                <td>$DateCommande</td>
                <td>$DateExpedition</td>
                <td>$FraisExpedition</td>
                </tr>
                ";
            }
            try{
                $requete = "SELECT prenom, nom, DateCommande, DateExpedition, FraisExpedition from tblClients
                            JOIN tblcommandes ON tblClients.noCLient = tblCommandes.refclient
                            WHERE (SELECT refclient from tblcommandes 
                            where ) == noclient

                ";
                $reponce = $con->query($requete);
                $tabFourni = $reponce->fetchALL (PDO::FETCH_ASSOC);
                echo"
                <table>
                <tr>
                <th>Date de commande</th>
                <th>Date D'expedition</th>
                <th>Frais d'expedition</th>
                </tr>
                Le client avec le plus de commande est :     $tabFourni[prenom]  $tabFourni[nom]    ?
                ";
                foreach($tabFourni as $fourni){
                    afficherFourni($fourni["DateCommande"], $fourni["DateExpedition"], $fourni["FraisExpedition"]);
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