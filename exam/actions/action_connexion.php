<?php session_start();?>
<?php
$users = $_POST["users"];
$password = $_POST["password"];
include "../include/connexion_bd.php";

    function ValidationConnexion($users, $password)
    {
        if($users != "" && $password != ""){
            $requete = "SELECT password from tblusers where utilisateur == $users" ;
                $reponce = $con->query($requete);
                $tabusers = $reponce->fetchALL (PDO::FETCH_ASSOC);
                $hashStockeEnBase = password_hash($password, PASSWORD_BCRYPT);
           try
           {
            if(password_verify($tabusers, $hashStockeEnBase))
            {
                $_SESSION["start"] = "start";
                header("Location: ../fournisseurs.php");
            }
                
           } 
           catch(PDOException $e)
           {
                echo $e->getMessage();
           }
        }
        else
        {
            $_SESSION["conne"] = "Mauvais utilisateur ou mauvais mot de passe";
            $_SESSION["marche"] = "";
            header("Location: ../connexion.php?message=Mauvais utilisateur ou mauvais mot de passe");
            exit();
        }
    }
    ValidationConnexion($users, $password);

?>