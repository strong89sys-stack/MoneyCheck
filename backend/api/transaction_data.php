<?php
    require __DIR__ . '/../config/config.php';

    // Autorise ton projet Vue (ex: localhost:5173) à interroger le PHP
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Content-Type: application/json; charset=UTF-8");

    // -------------------------------------- //
    $stmt = $conn->prepare("SELECT Description, Montant, DateDepense, libelle, lib_typCat
        FROM transaction as d, categorie as c, type_categorie as t
        WHERE d.cat_id = c.id
        AND c.typCat_id = t.id
        ORDER BY DateDepense DESC
        LIMIT 4
    ");
    if ($stmt->execute()){
        $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode($res);
?>