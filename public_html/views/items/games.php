<!DOCTYPE html>
<html lang="nl">

<?php
session_start();
require_once '../../../config/config.php';
require_once '../includes/head.php'; ?>

<body>
    <?php require_once '../includes/header.php'; ?>

    <?php

    $platform = $_GET['platform'] ?? '';
    $genre = $_GET['genre'] ?? '';
    $status = $_GET['status'] ?? '';
    $rating_min = $_GET['rating_min'] ?? '';
    $rating_max = $_GET['rating_max'] ?? '';

    $params = [];

    // verbinding
    require_once '../../../config/conn.php';

    // query
    $query = "SELECT * FROM games WHERE 1=1";


    if (!empty($platform)) {

        $query .= " AND platform = :platform";
        $params[':platform'] = $platform;
    }

    if (!empty($genre)) {

        $query .= " AND genre = :genre";
        $params[':genre'] = $genre;
    }

    if (!empty($status)) {

        $query .= " AND status = :status";
        $params[':status'] = $status;
    }

    if (!empty($rating_min) && !empty($rating_max)) {
        $query .= " AND rating BETWEEN :rating_min AND :rating_max";
        $params[':rating_min'] = $rating_min;
        $params[':rating_max'] = $rating_max;
    } elseif (!empty($rating_min)) {
        $query .= " AND rating >= :rating_min";
        $params[':rating_min'] = $rating_min;
    } elseif (!empty($rating_max)) {
        $query .= " AND rating <= :rating_max";
        $params[':rating_max'] = $rating_max;
    }



    // prepare
    $statement = $conn->prepare($query);

    // execute
    $statement->execute($params);


    //fetch all
    $games = $statement->fetchAll();

    ?>

    <div class="games-title-row">
        <h2 class="page-title"> GAMES </h2>

        <div class="title-row-buttons">
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a class="create-button" href="game-create.php">+ Game toevoegen</a>
            
            <button class="wishlist-button"><i class="fa-regular fa-heart"></i></button>

            <?php } ?>

        </div>


    </div>

    

    <div class="wishlist-modal">

        <div class="modal-content">

        <div class="modal-top">
            <h1> Wishlist </h1>
            <button class="wishlist-close"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form class="wishlist-form" action="<?= $base_url ?>/controllers/gameController.php" method="POST">

            <input type="hidden" name="action" value="wishlist">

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
                    <label for="release_year">Releasejaar</label>
                    <?php if (isset($errors['release_year'])) { ?>
                    <p class="error"><?= $errors['release_year'] ?></p>
                    <?php } ?>
                </div>

                <input type="number" id="release_year" name="release_year"
                    value="<?= htmlspecialchars($old['release_year'] ?? '') ?>">

                <input type="hidden" name="status" value="Wishlist">
            </div>


             <div class="form-group">
                <input type="hidden" id="image" name="image" value="<?= htmlspecialchars($old['image'] ?? '') ?>">

            </div>


            <button class="wishlist-submit" type="submit">Game toevoegen</button>
            </form>



        </div>
    </div>

    <?php

    if (isset($_GET['actie'])) {

        echo '<p class="confirmation">De game is succesvol ' . $_GET['actie'] . ' </p>';
    } ?>

    <form method="GET" class="filter-form">
        <div class="form-group">
            <label for="platform">Platform</label>

            <select name="platform" id="platform" onchange="this.form.submit()">
                <option value="">Kies een platform</option>
                <option value="PC" <?php if ($platform === 'PC') {
                                        echo 'selected';
                                    } ?>>PC</option>
                <option value="Playstation" <?php if ($platform === 'Playstation') {
                                                echo 'selected';
                                            } ?>>PlayStation
                </option>
                <option value="Xbox" <?php if ($platform === 'Xbox') {
                                            echo 'selected';
                                        } ?>>Xbox</option>
                <option value="Switch" <?php if ($platform === 'Switch') {
                                            echo 'selected';
                                        } ?>>Nintendo Switch</option>
            </select>
        </div>


        <div class="form-group">
            <label for="genre">Genre</label>

            <select name="genre" id="genre">
                <option value="">Kies een genre</option>
                <option value="Action" <?php if ($genre === 'Action') {
                                            echo 'selected';
                                        } ?>>Action</option>
                <option value="Adventure" <?php if ($genre === 'Adventure') {
                                                echo 'selected';
                                            } ?>>Adventure</option>
                <option value="RPG" <?php if ($genre === 'RPG') {
                                        echo 'selected';
                                    } ?>>RPG</option>
                <option value="Shooter" <?php if ($genre === 'Shooter') {
                                            echo 'selected';
                                        } ?>>Shooter</option>
                <option value="Horror" <?php if ($genre === 'Horror') {
                                            echo 'selected';
                                        } ?>>Horror</option>
                <option value="Racing" <?php if ($genre === 'Racing') {
                                            echo 'selected';
                                        } ?>>Racing</option>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status</label>

            <select name="status" id="status" onchange="this.form.submit()">
                <option value="">Kies een status</option>
                <option value="Wishlist" <?php if ($status === 'Wishlist') {
                                                echo 'selected';
                                            } ?>>Wishlist</option>
                <option value="In bezit" <?php if ($status === 'In bezit') {
                                                echo 'selected';
                                            } ?>>In bezit</option>
                <option value="Speelt nu" <?php if ($status === 'Speelt nu') {
                                                echo 'selected';
                                            } ?>>Speelt nu</option>
                <option value="Uitgespeeld" <?php if ($status === 'Uitgespeeld') {
                                                echo 'selected';
                                            } ?>>Uitgespeeld
                </option>
            </select>
        </div>

        <div class="form-group">
            <label> Beoordeling </label>
            <details id="rating-dropdown">
                <summary> Beoordeling <span>↓</span></summary>

                <div class="form-group">

                    <label>Min beoordeling</label>

                    <div class="rating">
                        <input type="radio" id="min-star5" name="rating_min" value="5">
                        <label for="min-star5">★</label>

                        <input type="radio" id="min-star4" name="rating_min" value="4">
                        <label for="min-star4">★</label>

                        <input type="radio" id="min-star3" name="rating_min" value="3">
                        <label for="min-star3">★</label>

                        <input type="radio" id="min-star2" name="rating_min" value="2">
                        <label for="min-star2">★</label>

                        <input type="radio" id="min-star1" name="rating_min" value="1">
                        <label for="min-star1">★</label>
                    </div>

                    <label>Max beoordeling</label>

                    <div class="rating">
                        <input type="radio" id="max-star5" name="rating_max" value="5">
                        <label for="max-star5">★</label>

                        <input type="radio" id="max-star4" name="rating_max" value="4">
                        <label for="max-star4">★</label>

                        <input type="radio" id="max-star3" name="rating_max" value="3">
                        <label for="max-star3">★</label>

                        <input type="radio" id="max-star2" name="rating_max" value="2">
                        <label for="max-star2">★</label>

                        <input type="radio" id="max-star1" name="rating_max" value="1">
                        <label for="max-star1">★</label>
                    </div>

                    <input type="submit" value="toepassen">

                </div>
            </details>

        </div>

        <a href="games.php" class="button-styling">Reset filters</a>

    </form>


    <?php

    if (count($games) > 0) {

        foreach ($games as $game) { ?>

            <div class='game-container'>
                <img class="game-image" src="<?= $game['image']; ?>" onerror="this.src='<?= $base_url ?>/assets/img/Placeholder.png'">

                <div class="game-content">
                    <div class='game-box'>
                        <div class="game-info">
                            <h4><?= $game['release_year'] ?></h4>
                            <h2><?= $game['name'] ?></h2>
                        </div>

                        <div class="game-info2">
                            <div class="game-genre-platform">
                                <h3><?= $game['genre'] ?></h3>
                                <h3><?= $game['platform'] ?></h3>
                            </div>
                            <h4><?php for ($i = 1; $i <= 5; $i++) {

                                    if ($i <= $game['rating']) {
                                        echo '<span class="star-filled">★</span>';
                                    } else echo '<span class="star-empty">☆</span>';
                                } ?> </h4>
                        </div>
                    </div>
                    <div class='game-box'>
                        <div class="game-details">
                            <p><?= $game['note'] ?></p>
                            <div>
                                <h3><?= "Status:" . " " . $game['status'] ?></h3>
                                <?php if (!empty($game['recommended_by'])) {
                                    echo "<h3 class='recommended'>Aangeraden door: " . $game['recommended_by'] . " </h3>";
                                } ?>

                            </div>
                        </div>

                        <div class="game-actions">

                            <?php if (isset($_SESSION['user_id'])) { ?>

                                <a class="admin-buttons" href="game-edit.php?id=<?= $game['id'] ?>">
                                    Bewerken
                                </a>

                                <form class="delete-form" action="<?= $base_url ?>/controllers/gameController.php" method='POST'>

                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $game['id'] ?>">
                                    <input type="submit" class="admin-buttons" value="verwijderen">

                                </form>

                            <?php } ?>

                            <a class="button-styling" href=""> Lees meer </a>

                        </div>
                    </div>
                </div>
            </div>


    <?php
        }
    } else {

        echo "<div class='game-container'><h2>Er zijn nog geen games toegevoegd</h2></div>";
    }

    ?>

    <?php require_once '../includes/footer.php' ?>
    <script src="../../../assets/js/script.js"></script>
</body>

</html>