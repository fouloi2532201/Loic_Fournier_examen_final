<?php session_start();?>
<?php

$users = $_POST["users"];
$password = $_POST["password"];
$fonction = $_POST["fonction"];
include "../include/connexion_bd.php";

    function ValidationInscription($users, $password, $fonction, $con)
    {
        if($users != "" && $password != "")
        {
           try
           {
            $hashStockeEnBase = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $con->prepare('INSERT INTO tblUsers (username, password, fonction) VALUES (?,?,?)');
            $stmt->execute([
                $users,
                $hashStockeEnBase,
                $fonction          ]);
                $_SESSION["conne"] = "";
                $_SESSION["marche"] = "Ton compte est crée tu doit tout de suite te connectée";
                header("Location: ../connexion.php");
           } 
           catch(PDOException $e)
           {
                echo $e->getMessage();
           }

        }
        else
        {
            header("Location: ../connexion.php?message=Sa ne marche pas ya une colonne vide");
            exit();
        }
    }
    ValidationInscription($users, $password, $fonction, $con);

    
?>