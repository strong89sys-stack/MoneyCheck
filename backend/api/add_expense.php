<?php
    require __DIR__ . '/../config/config.php';

    // Autorise ton projet Vue (ex: localhost:5173) à interroger le PHP
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: *");
    header("Content-Type: application/json; charset=UTF-8");

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS'){
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['message' => 'JSON invalide']);
        exit;
    }

    $description = trim($data['description'] ?? '');
    $montant = $data['montant'] ?? null;
    $date_depense = $data['date_depense'] ?? '';
    $cat_id = $data['cat_id'] ?? null;
    $user_id = $data['user_id'] ?? null;

    if ($description === '' || !$montant || $date_depense === '' || !$cat_id || !$user_id) {
        http_response_code(422);
        echo json_encode(['message' => 'Tous les champs sont obligatoires']);
        exit;
    }

    $sql = "INSERT INTO transaction (Description, Montant, DateDepense, user_id, cat_id)
            VALUES (:description, :montant, :date_depense, :user_id, :cat_id)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':description' => $description,
        ':montant' => $montant,
        ':date_depense' => $date_depense,
        ':user_id' => $user_id,
        ':cat_id' => $cat_id
    ]);

    echo json_encode([
        'message' => 'Dépense ajoutée avec succès',
        'id' => $conn->lastInsertId()
    ]);
    
?>