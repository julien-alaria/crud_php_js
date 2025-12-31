<?php
session_start();
header("Content-Type: application/json");

try {
    $pdo = new PDO("mysql:host=localhost;dbname=crud_phpjs;charset=utf8", "root", "1234");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_POST["email"], $_POST["password"])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Champs manquants"]);
        exit;
    }

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT id, name, password, role FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user["password"])) {
        http_response_code(401);
        echo json_encode(["success" => false, "message" => "Identifiants invalides"]);
        exit;
    }
    
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_name"] = $user["name"];
    $_SESSION["user_role"] = $user["role"];

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    echo json_encode(["success" => true, "message" => "Connexion réussie", 
    "user" => [
        "id" => $user["id"],
        "name" => $user["name"],
        "role" => $user["role"]
        ]
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}