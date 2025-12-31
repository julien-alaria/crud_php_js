<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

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
    <title>CRUD PHP JS</title>
</head>
<body>

    <button id="logout-btn">Déconnexion</button>

    <h1>Liste des Utilisateurs</h1>
    <div class="ul-div">
        <ul class="userList" id="userList"></ul>
    </div>

    <div class="create-form-div">
        <fieldset>
            <legend>Création utilisateur</legend>
            <form action="" id="create-form">

                <label for="name">Nom:</label>
                <input type="text" name="name" id="name" required>

                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>

                <label for="password">Mot de passe:</label>
                <input type="password" name="password" id="password" required>

                <label for="confirm-password">Confirmation mot de passe:</label>
                <input type="password" name="confirm-password" id="confirm-password" required>

                <input type="submit" value="créer">
            </form>
        </fieldset>
        
    </div>

    <div class="update-form-div">
        <fieldset>
            <legend>Modification utilisateur</legend>
            <form action="" id="update-form">
                <input type="hidden" name="id" id="update-id">

                <label for="update-name">Nom:</label>
                <input type="text" name="name" id="update-name">

                <label for="update-email">Email:</label>
                <input type="email" name="email" id="update-email">

                <label for="update-password">Mot de passe:</label>
                <input type="password" name="password" id="update-password">

                <input type="submit" value="modifier">
                <input type="button" id="cancel-update" value="annuler">
            </form>
        </fieldset>
    </div>

    <div class="message-div"></div>

    <script src="script.js"></script>
</body>
</html>