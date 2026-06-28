<?php
    require __DIR__ . '/../config/config.php';
    // Autorise ton projet Vue (ex: localhost:5173) à interroger le PHP
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Content-Type: application/json; charset=UTF-8");

    // Tes données (plus tard, ça viendra d'une base de données SQL)
    $total_expenses = null;
    $stmt = $conn->prepare("
        Select sum(Montant)
        From depenses
    ");
    if($stmt->execute()){
        $total_expenses = $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // $transactions = [
    //     [
    //         "id" => 1,
    //         "name" => "Salaire",
    //         "type" => "income",
    //         "amount" => 2500,
    //         "category" => "Salaire",
    //         "date" => "2026-06-26"
    //     ],
    //     [
    //         "id" => 2,
    //         "name" => "Courses Leclerc",
    //         "type" => "expense",
    //         "amount" => 120,
    //         "category" => "Nourriture",
    //         "date" => "2026-06-25"
    //     ]
    // ];

    echo json_encode([
        'total_expenses' => $total_expenses['sum(Montant)']
    ]);
    exit();

?>