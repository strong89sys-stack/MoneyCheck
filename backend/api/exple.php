<?php
    // 1. Autoriser Vue (qui tourne sur un autre port, ex: localhost:5173) à lire les données
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

    // 2. Dire au navigateur que le contenu renvoyé est du JSON (et pas du HTML)
    header("Content-Type: application/json; charset=UTF-8");

    // 3. Simuler une requête en Base de Données (PDO)
    // Imaginons que c'est le résultat de ton $statement->fetchAll(PDO::FETCH_ASSOC);
    $transactions = [
        [
            "id" => 1,
            "name" => "Salaire",
            "type" => "income",
            "amount" => 3000.00,
            "category" => "Salary",
            "date" => "2026-06-25"
        ],
        [
            "id" => 2,
            "name" => "Courses Leclerc",
            "type" => "expense",
            "amount" => 135.00,
            "category" => "Groceries",
            "date" => "2026-06-23"
        ]
    ];

    // 4. Convertir le tableau PHP en chaîne JSON et l'afficher
    echo json_encode($transactions);
    exit();

    /*
    import { ref, onMounted } from 'vue'

    const transactions = ref([])

    onMounted(async () => {
    try {
        const response = await fetch('http://localhost/mon-api/transactions.php')
        transactions.value = await response.json() // C'est ici que le JSON PHP est lu !
    } catch (error) {
        console.error("Impossible de charger les données :", error)
    }
    })*/
?>