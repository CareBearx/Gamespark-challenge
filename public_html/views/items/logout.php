<!DOCTYPE html>
<html lang="nl">

<?php
session_start();
require_once '../../../config/config.php';
require_once '../includes/head.php';
?>

<body>

    <?php require_once '../includes/header.php'; ?>

     <?php if(isset($_GET['actie'])) { ?>

    <h2 class='confirmation'> Je bent succesvol <?= $_GET['actie'] ?> </h2>

    <?php } ?>

    <?php if (isset($_SESSION['user_id'])) { ?>

        <h2>Welkom Liam!</h2>

        <form action="<?= $base_url ?>/controllers/loginController.php" method="POST">
            <input type="hidden" name="action" value="logout">
            <button type="submit">Uitloggen</button>
        </form>

    <?php } else {

        header('Location: login.php?msg=Log eerst in');
    exit;

    } ?>


<?php require_once '../includes/footer.php' ?>

</body>
</html>
