<!DOCTYPE html>
<html lang="nl">

<?php require_once '../assets/includes/head.php'; ?>

<body>
    <?php require_once '../assets/includes/header.php'; ?>
    <form class="login-form" action="../controllers/gameController.php" method="POST">
        <h2 class="login-h2">Inloggen</h2>
        <label for="username">Gebruikersnaam</label> 
        <input id='username' type='text' name="username">

        <label for="password">Wachtwoord</label>
        <input id="password" type='password' name="password">
        <input class="submit-button" type="submit" name="submit">
    </form>

 <script src="../assets/js/script.js"></script>

</body>
</html>