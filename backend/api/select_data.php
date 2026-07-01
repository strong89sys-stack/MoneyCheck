<?php
    require __DIR__ . '/../config/config.php';

    // Autorise ton projet Vue (ex: localhost:5173) à interroger le PHP
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Content-Type: application/json; charset=UTF-8");

    // -------------------------------------- //
    $stmt = $conn->prepare("SELECT *
        FROM categorie
        WHERE typCat_id = 1
    ");
    if($stmt->execute()){
        $res1 = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $stmt = $conn->prepare("SELECT *
        FROM categorie
        WHERE typCat_id = 2
    ");
    if($stmt->execute()){
        $res2 = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([$res1, $res2]);
?>