<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <link rel="stylesheet" href="assets/style.css">
    <title>Login_page_test</title>
</head>
<body>
    <h1>Connexion</h1>

    <div class="login-div">
        <form id="login-form">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Mot de passe:</label>
            <input type="password" name="password" id="password" required>

            <input type="submit" value="Se connecter">
        </form>
        <div id="login-message" class="message-div"></div>
    </div>

    <script src="login.js"></script>
</body>
</html>




