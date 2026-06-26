<?php
    $host = "localhost";
    $user = "root";
    $db = "expenses";
    $passwd = "";
    
    try{
        $conn = new PDO(
            "mysql:host=$host;dbname=$db;charset=utf8",
            $user,
            $passwd
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
        echo "Erreur : ". $e->getMessage();
    }
?>