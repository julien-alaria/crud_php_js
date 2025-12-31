<?php
session_start();
ini_set("display_errors", 0);
error_reporting(0);

header("Content-type: application/json");

if(!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Non autorisé"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        http_response_code(403);
        echo json_encode(["error" => "CSRF invalide"]);
        exit;
    }
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=crud_phpjs;charset=utf8", "root", "1234");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === "POST") {

        if (isset($_POST["deleteUser"])) {
            $deleteUser = (int) $_POST["deleteUser"];

            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$deleteUser]);

            echo json_encode(["success" => true, "message" => "Données supprimées"]);
            exit;
        }

        if (isset($_POST["updateUser"], $_POST["name"], $_POST["email"])) {
            $id = (int) $_POST["updateUser"];
            $name = trim($_POST["name"]);
            $email = trim($_POST["email"]);
            $password = trim($_POST["password"]);

            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $hashedPassword, $id]);
            } else {
                $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $id]);
            }
            echo json_encode(["success" => true, "message" => "Données mises à jour"]);
            exit;
        }

        if (isset($_POST["name"], $_POST["email"], $_POST["password"], $_POST["confirm-password"])) {
            $name = trim($_POST["name"]);
            $email = trim($_POST["email"]);
            $password = trim($_POST["password"]);
            $confirmPassword = trim($_POST["confirm-password"]);

            if ($password !== $confirmPassword) {
                echo json_encode(["success" => false, "message" => "Les mots de passe ne correspondent pas."]);
                exit;
            }

            if (strlen($password) < 6) {
                echo json_encode(["success" => false, "message" => "Le mot de passe doit contenir un minimum de 6 caractères."]);
                exit;
            }

            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                echo json_encode(["success" => false, "message" => "Email déjà utilisé"]);
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, $hashedPassword]);

            echo json_encode(["success" => true, "message" => "Données enregistrées"]);
            exit;
        }
    }

    $sql = "SELECT id, name, email, role, created_at FROM users";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($results);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
