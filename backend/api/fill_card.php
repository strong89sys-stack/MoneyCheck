<?php
    require __DIR__ . '/../config/config.php';
    // Autorise ton projet Vue (ex: localhost:5173) à interroger le PHP
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Content-Type: application/json; charset=UTF-8");

    // Tes données (plus tard, ça viendra d'une base de données SQL)
    $total_expenses = null;
    $stmt = $conn->prepare("SELECT sum(Montant)
        FROM transaction as d, categorie as c
        WHERE d.cat_id = c.id
        AND c.typCat_id = 1
    ");
    if($stmt->execute()){
        $total_expenses = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $stmt = $conn->prepare("SELECT sum(Montant)
        FROM transaction as d, categorie as c
        WHERE d.cat_id = c.id
        AND c.typCat_id = 2
    ");
    if($stmt->execute()){
        $total_income = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    $balance = -$total_expenses['sum(Montant)'] + $total_income['sum(Montant)'];


    echo json_encode([
        'total_expenses' => $total_expenses['sum(Montant)'],
        'total_income' => $total_income['sum(Montant)'],
        'balance' => $balance
    ]);
    exit();

?>