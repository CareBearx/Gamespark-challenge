<!DOCTYPE html>
<html lang="nl">

<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?msg=Log eerst in');
    exit;
}

require_once '../../../config/config.php';
require_once '../includes/head.php'; 
?>

<body>
    <?php require_once '../includes/header.php'; ?>
    <div class="breadcrumb">
        <a href="games.php" class="games-page">Games</a>
        <span>
            < </span>
                <span> Create game </span>
    </div>

    <?php
    $errors = $_SESSION['errors'] ?? [];
    $old = $_SESSION['old'] ?? '';

    unset($_SESSION['errors']);
    unset($_SESSION['old']);
    ?>

    <form class="create-form" action="<?= $base_url ?>/controllers/gameController.php" method="POST">

        <input type="hidden" name="action" value="create">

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

                <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <div class="label-container">
                    <label for="image">Afbeelding URL</label>
                    <?php if (isset($errors['image'])) { ?>
                    <p class="error"><?= $errors['image'] ?></p>
                    <?php } ?>
                </div>
                <input type="url" id="image" name="image" value="<?= htmlspecialchars($old['image'] ?? '') ?>">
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

                <select id="platform" name="platform" value="<?= htmlspecialchars($old['platform'] ?? '') ?>">
                    <option value="">Kies een platform</option>
                    <option value="PC" <?php if(($old['platform'] ?? '') == 'PC') {echo 'selected';} ?>>PC</option>
                    <option value="Playstation"
                        <?php if(($old['platform'] ?? '') == 'Playstation') {echo 'selected';} ?>>PlayStation</option>
                    <option value="Xbox" <?php if(($old['platform'] ?? '') == 'Xbox') {echo 'selected';} ?>>Xbox
                    </option>
                    <option value="Nintendo switch"
                        <?php if(($old['platform'] ?? '') == 'Nintendo switch') {echo 'selected';} ?>>Nintendo Switch
                    </option>
                </select>
            </div>

            <div class="form-group">
                <div class="label-container">
                    <label>Genre</label>
                   
                </div>

                <details>
                    <summary> Kies een genre </summary>

                        <label><input type="checkbox" name="genres[]" value="Action"> Action</label>
                        <label><input type="checkbox" name="genres[]" value="Adventure"> Adventure</label>
                        <label><input type="checkbox" name="genres[]" value="RPG"> RPG</label>
                        <label><input type="checkbox" name="genres[]" value="FPS"> FPS</label>
            
                        <label><input type="checkbox" name="genres[]" value="Open World"> Open World</label>
                        <label><input type="checkbox" name="genres[]" value="Survival"> Survival</label>
                        <label><input type="checkbox" name="genres[]" value="Horror"> Horror</label>
                        <label><input type="checkbox" name="genres[]" value="Strategy"> Strategy</label>
            
                        <label><input type="checkbox" name="genres[]" value="Sports"> Sports</label>
                        <label><input type="checkbox" name="genres[]" value="Racing"> Racing</label>
                        <label><input type="checkbox" name="genres[]" value="Fighting"> Fighting</label>
    
                        <label><input type="checkbox" name="genres[]" value="Puzzle"> Puzzle</label>

                </details>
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
                    value="<?= htmlspecialchars($old['release_year'] ?? '') ?>">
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
                    <option value="Wishlist" <?php if (($old['status'] ?? '') == 'Wishlist') { echo 'selected';} ?>>
                        Wishlist</option>
                    <option value="In bezit" <?php if (($old['status'] ?? '') == 'In bezit') { echo 'selected';} ?>>In
                        bezit</option>
                    <option value="Speelt nu" <?php if (($old['status'] ?? '') == 'Speelt nu') { echo 'selected';} ?>>
                        Speelt nu</option>
                    <option value="Uitgespeeld"
                        <?php if (($old['status'] ?? '') == 'Uitgespeeld') { echo 'selected';} ?>>Uitgespeeld</option>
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

                <textarea id="note" name="note"><?= htmlspecialchars($old['note'] ?? '') ?></textarea>
            </div>

            <div class="form-group">

                <label for="recommended_by">
                    Aangeraden door <span class="optional">Optioneel</span>
                </label>

                <input type="text" id="recommended_by" name="recommended_by"
                    value="<?= htmlspecialchars($old['recommended_by'] ?? '') ?>">

                <div class="rating-container">

                    <label>Rating</label>

                    <div class="rating">
                        <input type="radio" id="star5" name="rating" value="5">
                        <label for="star5">★</label>

                        <input type="radio" id="star4" name="rating" value="4">
                        <label for="star4">★</label>

                        <input type="radio" id="star3" name="rating" value="3">
                        <label for="star3">★</label>

                        <input type="radio" id="star2" name="rating" value="2">
                        <label for="star2">★</label>

                        <input type="radio" id="star1" name="rating" value="1">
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