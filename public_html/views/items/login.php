<!DOCTYPE html>
<html lang="nl">

<?php
session_start();
require_once '../../../config/config.php';
require_once '../includes/head.php'; ?>

<body>

    <?php require_once '../includes/header.php'; ?>

        <?php if(isset($_GET['actie'])) { ?>

    <h2 class='confirmation'> Je bent succesvol <?= $_GET['actie'] ?> </h2>

    <?php } ?>

    <form class="login-form" action="<?= $base_url ?>/controllers/loginController.php" method="POST">
        <input type="hidden" name="action" value="login">

        <h2 class="login-h2">Inloggen</h2>
        <label for="username">Gebruikersnaam</label>
        <input id='username' type='text' name="username">

        <label for="password">Wachtwoord</label>
        <input id="password" type='password' name="password">
        <input class="submit-button" type="submit" name="submit">

       <?php if(isset($_GET['msg'])) { ?>

    <h2 class='error large'> <?= $_GET['msg'] ?> </h2>

    <?php } ?>
    </form>

    <?php require_once '../includes/footer.php' ?>
    <script src="<?= $base_url ?>/assets/js/script.js"></script>

</body>

</html>