<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cantarell:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">
    <link rel="icon" href="../assets/img/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Coustard:wght@400;900&family=Orelega+One&family=Patua+One&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
        rel="stylesheet">
</head>

<body>
    <?php require_once '../assets/includes/header.php'; ?>



    <?php

    $platform = $_GET['platform'] ?? '';
    $genre = $_GET['genre'] ?? '';
    $status = $_GET['status'] ?? '';
    $rating_min = $_GET['rating_min'] ?? '';
    $rating_max = $_GET['rating_max'] ?? '';

    $params = [];

        // verbinding
    require_once '../config/conn.php';
    
    // query
    $query = "SELECT * FROM games WHERE 1=1";


    if(!empty($platform)) {

    $query .= " AND platform = :platform";
    $params[':platform'] = $platform;

    }
    
    if(!empty($genre)) {

    $query .= " AND genre = :genre";
    $params[':genre'] = $genre;
    }

    if(!empty($status)) {

    $query .= " AND status = :status";
    $params[':status'] = $status;
    }

    if(!empty($rating_min) && !empty($rating_max)) {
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
        <a class="create-button" href="game-create.php">+ Game toevoegen</a>
    </div>

    <?php 
    if (isset($_GET['toegevoegd'])) {

        echo '<p class="confirmation">De game is succesvol toegevoegd!</p>';
    } ?>

    <form method="GET" class="filter-form">
        <div class="form-group">
            <label for="platform">Platform</label>

            <select name="platform" id="platform" onchange="this.form.submit()">
                <option value="">Kies een platform</option>
                <option value="PC" <?php if($platform ==='PC') {echo'selected';}?>>PC</option>
                <option value="Playstation" <?php if($platform ==='Playstation') {echo'selected';}?>>PlayStation
                </option>
                <option value="Xbox" <?php if($platform ==='Xbox') {echo'selected';}?>>Xbox</option>
                <option value="Switch" <?php if($platform ==='Switch') {echo'selected';}?>>Nintendo Switch</option>
            </select>
        </div>


        <div class="form-group">
            <label for="genre">Genre</label>

            <select name="genre" id="genre" onchange="this.form.submit()">
                <option value="">Kies een genre</option>
                <option value="Action" <?php if($genre === 'Action') {echo'selected';} ?>>Action</option>
                <option value="Adventure" <?php if($genre === 'Adventure') {echo'selected';} ?>>Adventure</option>
                <option value="RPG" <?php if($genre === 'RPG') {echo'selected';} ?>>RPG</option>
                <option value="Shooter" <?php if($genre === 'Shooter') {echo'selected';} ?>>Shooter</option>
                <option value="Horror" <?php if($genre === 'Horror') {echo'selected';} ?>>Horror</option>
                <option value="Racing" <?php if($genre === 'Racing') {echo'selected';} ?>>Racing</option>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Status</label>

            <select name="status" id="status" onchange="this.form.submit()">
                <option value="">Kies een status</option>
                <option value="Wishlist" <?php if($status === 'Wishlist') {echo'selected';} ?>>Wishlist</option>
                <option value="In bezit" <?php if($status === 'In bezit') {echo'selected';} ?>>In bezit</option>
                <option value="Speelt nu" <?php if($status === 'Speelt nu') {echo'selected';} ?>>Speelt nu</option>
                <option value="Uitgespeeld" <?php if($status === 'Uitgespeeld') {echo'selected';} ?>>Uitgespeeld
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
        <img class="game-image" src="<?= $game['image']; ?>" onerror="this.src='../assets/img/Placeholder.png'">

        <div class="game-content">
            <div class='game-box'>
                <div class="game-info">
                    <h4><?=$game['release_year']?></h4>
                    <h2><?=$game['name']?></h2>
                </div>

                <div class="game-info2">
                    <div class="game-genre-platform">
                        <h3><?= $game['genre']?></h3>
                        <h3><?= $game['platform']?></h3>
                    </div>
                    <h4><?php for ($i = 1; $i <= 5; $i++) {
                        
                        if ($i <= $game['rating']) {
                        echo'<span class="star-filled">★</span>';
                        
                        } else echo '<span class="star-empty">☆</span>';
                    
                    } ?> </h4>
                </div>
            </div>
            <div class='game-box'>
                <div class="game-details">
                    <p><?=$game['note']?></p>
                    <div>
                        <h3><?= "Status:" . " ". $game['status']?></h3>
                        <h3><?php if(!empty($game['recommended_by'])) { echo "Aangeraden door: " . $game['recommended_by']; }?>
                        </h3>
                    </div>
                </div>

                <div class="game-actions">
                    <a class="button-styling" href=""> Verwijderen </a>

                    <a class="button-styling" <?= " href='game-edit.php?id=".$game['id']."'>"; ?> Bewerken </a>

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


    <script src="../assets/js/script.js"></script>
</body>

</html>