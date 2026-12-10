<!DOCTYPE html>
<html lang="nl">

<?php
session_start();
require_once '../../../config/config.php';
require_once '../includes/head.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?msg=Log eerst in');
    exit;
}

?>



<body>
    <?php require_once '../includes/header.php'; ?>

     <div class="breadcrumb">
        <a href="games.php" class="games-page">Games</a>
        <span>
            < </span>
                <span> Edit game </span>
    </div>

    <?php
    $errors = $_SESSION['errors'] ?? [];

    unset($_SESSION['errors']);

    require_once $base_url '/config/conn.php';

    $id = $_GET['id'] ?? NULL;

    if(is_numeric($id)) {

    $query = 'SELECT * FROM games WHERE id = :id';

    $statement = $conn->prepare($query);

    $statement->execute([

    ':id' => $id
    
    ]);

    $game = $statement->fetch();


    }

    ?>

    <form class="create-form" action="<?= $base_url ?>/controllers/gameController.php" method="POST">

        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?= $id ?>">

        <?php if(isset($errors['duplicate'])) { ?>

        <p class="error"><?=$errors['duplicate']?></p>

        <?php } ?>

        <h1>Nieuwe game toevoegen</h1>

        <div class="form-row">

            <div class="form-group">
                <div class="label-container">
                    <label for="name">Game naam</label>
                    <?php if (isset($errors['name'])) { ?>
                    <p class="error"><?= $errors['name'] ?></p>
                    <?php } ?>
                </div>

                <input type="text" id="name" name="name" value="<?= htmlspecialchars($game['name']) ?>">
            </div>

            <div class="form-group">
                <div class="label-container">
                    <label for="image">Afbeelding URL</label>
                    <?php if (isset($errors['image'])) { ?>
                    <p class="error"><?= $errors['image'] ?></p>
                    <?php } ?>
                </div>
                <input type="url" id="image" name="image" value="<?= htmlspecialchars($game['image']) ?>">
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <div class="label-container">
                    <label for="platform">Platform</label>
                    <?php if (isset($errors['platform'])) { ?>
                    <p class="error"><?= $errors['platform'] ?></p>
                    <?php } ?>
                </div>

                <select id="platform" name="platform">
                    <option value="">Kies een platform</option>
                    <option value="PC" <?php if(($game['platform'] ?? '') == 'PC') {echo 'selected';} ?>>PC</option>
                    <option value="Playstation"
                        <?php if(($game['platform'] ?? '') == 'Playstation') {echo 'selected';} ?>>PlayStation</option>
                    <option value="Xbox" <?php if(($game['platform'] ?? '') == 'Xbox') {echo 'selected';} ?>>Xbox
                    </option>
                    <option value="Nintendo switch"
                        <?php if(($game['platform'] ?? '') == 'Nintendo switch') {echo 'selected';} ?>>Nintendo Switch
                    </option>
                </select>
            </div>

            <div class="form-group">
                <div class="label-container">
                    <label for="genre">Genre</label>
                    <?php if (isset($errors['genre'])) { ?>
                    <p class="error"><?= $errors['genre'] ?></p>
                    <?php } ?>
                </div>

                <select id="genre" name="genre">
                    <option value="">Kies een genre</option>
                    <option value="Action" <?php if(($game['genre'] ?? '') == 'Action') {echo 'selected';}?>>Action
                    </option>
                    <option value="Adventure" <?php if(($game['genre'] ?? '') == 'Adventure') {echo 'selected';}?>>
                        Adventure</option>
                    <option value="RPG" <?php if(($game['genre'] ?? '') == 'RPG') {echo 'selected';}?>>RPG</option>
                    <option value="Shooter" <?php if(($game['genre'] ?? '') == 'Shooter') {echo 'selected';}?>>Shooter
                    </option>
                    <option value="Horror" <?php if(($game['genre'] ?? '') == 'Horror') {echo 'selected';}?>>Horror
                    </option>
                    <option value="Racing" <?php if(($game['genre'] ?? '') == 'Racing') {echo 'selected';}?>>Racing
                    </option>
                </select>
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <div class="label-container">
                    <label for="release_year">Releasejaar</label>
                    <?php if (isset($errors['release_year'])) { ?>
                    <p class="error"><?= $errors['release_year'] ?></p>
                    <?php } ?>
                </div>

                <input type="number" id="release_year" name="release_year"
                    value="<?= htmlspecialchars($game['release_year'] ?? '') ?>">
            </div>

            <div class="form-group">
                <div class="label-container">
                    <label for="status">Status</label>
                    <?php if (isset($errors['status'])) { ?>
                    <p class="error"><?= $errors['status'] ?></p>
                    <?php } ?>
                </div>

                <select id="status" name="status">
                    <option value="">Kies een status</option>
                    <option value="Wishlist" <?php if (($game['status'] ?? '') == 'Wishlist') { echo 'selected';} ?>>
                        Wishlist</option>
                    <option value="In bezit" <?php if (($game['status'] ?? '') == 'In bezit') { echo 'selected';} ?>>In
                        bezit</option>
                    <option value="Speelt nu" <?php if (($game['status'] ?? '') == 'Speelt nu') { echo 'selected';} ?>>
                        Speelt nu</option>
                    <option value="Uitgespeeld"
                        <?php if (($game['status'] ?? '') == 'Uitgespeeld') { echo 'selected';} ?>>Uitgespeeld</option>
                </select>
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <div class="label-container">
                    <label for="note">Notitie</label>
                    <?php if (isset($errors['note'])) { ?>
                    <p class="error"><?= $errors['note'] ?></p>
                    <?php } ?>
                </div>

                <textarea id="note" name="note"><?= htmlspecialchars($game['note'] ?? '') ?></textarea>
            </div>

            <div class="form-group">

                <label for="recommended_by">
                    Aangeraden door <span class="optional">Optioneel</span>
                </label>

                <input type="text" id="recommended_by" name="recommended_by"
                    value="<?= htmlspecialchars($game['recommended_by'] ?? '') ?>">

                <div class="rating-container">

                    <label>Rating</label>

                    <div class="rating">
                        <input type="radio" id="star5" name="rating" value="5" <?php if($game['rating'] == '5') {echo'checked';} ?> >
                        <label for="star5">★</label>

                        <input type="radio" id="star4" name="rating" value="4" <?php if($game['rating'] == '4') {echo'checked';} ?>>
                        <label for="star4">★</label>

                        <input type="radio" id="star3" name="rating" value="3" <?php if($game['rating'] == '3') {echo'checked';} ?>>
                        <label for="star3">★</label>

                        <input type="radio" id="star2" name="rating" value="2" <?php if($game['rating'] == '2') {echo'checked';} ?>>
                        <label for="star2">★</label>

                        <input type="radio" id="star1" name="rating" value="1" <?php if($game['rating'] == '1') {echo'checked';} ?>>
                        <label for="star1">★</label>
                    </div>

                    <?php if (isset($errors['rating'])) { ?>
                    <p class="error"><?= $errors['rating'] ?></p>
                    <?php } ?>


                </div>

            </div>

        </div>

        <button type="submit">Game toevoegen</button>

    </form>





    <?php require_once '../includes/footer.php' ?>
    <script src="<?= $base_url ?>/assets/js/script.js"></script>
</body>

</html>