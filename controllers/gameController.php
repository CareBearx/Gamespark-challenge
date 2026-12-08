<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Dit formulier accepteert alleen POST requests');
}

// echo '<pre>';
// print_r($_POST);
// echo '</pre>';
// exit;

$action = $_POST['action'] ?? '';

if ($action == 'create') {

// Database verbinding
    require_once '../config/conn.php';

// Formulier gegevens ophalen en in variabelen zetten
    $name = strtolower(trim($_POST['name'] ?? ''));
    $image = trim($_POST['image'] ?? '');
    

    $platform = $_POST['platform'] ?? '';

    $allowed_platform = [
        'PC',
        'Playstation',
        'Xbox',
        'Nintendo switch'
    ];



    $genre = $_POST['genre'] ?? '';

    $allowed_genre = [
        'Action',
        'Adventure',
        'RPG',
        'Shooter',
        'Horror',
        'Racing'
    ];

    $releaseYear = $_POST['release_year'] ?? '';


    $status = $_POST['status'] ?? '';

    $allowed_status = [
        'Wishlist',
        'In bezit',
        'Speelt nu',
        'Uitgespeeld'
    ];

    $note = trim($_POST['note'] ?? '' );

    $recommended = trim($_POST['recommended_by'] ?? '');

    $rating = $_POST['rating'] ?? 0;

    $allowed_ratings = [
        0,
        '1',
        '2',
        '3',
        '4',
        '5'
    ];

// dubbele game voorkomen
$query = 'SELECT * FROM games WHERE name = :name AND release_year = :release_year';

$statement = $conn->prepare($query);

$statement->execute([

    ':release_year' => $releaseYear,
    ':name' => $name
]);

$dubbleGames = $statement->fetchall();


// Valideren 
    session_start();

    $errors = [];
    if($dubbleGames) {
    $errors['duplicate'] = '* Deze game met dit releasejaar bestaat al';
}

    if (empty($name)) {
    $errors['name'] = '*Game naam is verplicht';
}

    if (!filter_var($image, FILTER_VALIDATE_URL, true)) {

        $errors['image'] = '*Gebruik een geldige afbeelding URL';
    }

    if (!in_array($platform, $allowed_platform, true)) {
        $errors['platform'] = '*Kies een geldige platform';
    }

    if(empty($releaseYear) || !is_numeric($_POST['release_year']) || $_POST['release_year'] >= 2030 || $_POST['release_year'] <= 1980) {
        $errors['release_year'] = '*Kies een geldig jaartal';
    } 

    if(!in_array($rating, $allowed_ratings, true)) {
        $errors['rating'] = '*Kies een geldige rating';
    }

    if(!in_array($genre, $allowed_genre, true)) {
        $errors['genre'] = '*Kies een geldige genre';
    }

      if(!in_array($status, $allowed_status, true)) {
        $errors['status'] = '*Kies een geldige status';
    }

    if(strlen($note) > 280) {
        $errors['note'] = '*De notitie mag maximaal 280 tekens bevatten';
    }


    if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;

    header('Location: ../public_html/game-create.php');
    exit;

    }


    $query = '
    INSERT INTO games 
    (name, image, platform, genre, release_year, status, note, recommended_by, rating) 

    VALUES 
    (:name, :image, :platform, :genre, :release_year, :status, :note, :recommended_by, :rating)
    ';

    $statement = $conn->prepare($query);

    $statement->execute([

    ':name' => $name,
    ':image' => $image,
    ':platform' => $platform,
    ':genre' => $genre,
    ':release_year' => $releaseYear,
    'status' => $status,
    ':note' => $note,
    ':recommended_by' => $recommended,
    ':rating' => $rating

    ]);

    header('location: ../public_html/games.php?actie=toegevoegd');
    exit;
    
}


if($action == 'edit') {

// Database verbinding
    require_once '../config/conn.php';

// Formulier gegevens ophalen en in variabelen zetten
  
$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        exit('Ongeldig ID');
    }

    $name = strtolower(trim($_POST['name'] ?? ''));
    $image = trim($_POST['image'] ?? '');
    

    $platform = $_POST['platform'] ?? '';

    $allowed_platform = [
        'PC',
        'Playstation',
        'Xbox',
        'Nintendo switch'
    ];



    $genre = $_POST['genre'] ?? '';

    $allowed_genre = [
        'Action',
        'Adventure',
        'RPG',
        'Shooter',
        'Horror',
        'Racing'
    ];

    $releaseYear = $_POST['release_year'] ?? '';


    $status = $_POST['status'] ?? '';

    $allowed_status = [
        'Wishlist',
        'In bezit',
        'Speelt nu',
        'Uitgespeeld'
    ];

    $note = trim($_POST['note'] ?? '' );

    $recommended = trim($_POST['recommended_by'] ?? '');

    $rating = $_POST['rating'] ?? 0;

    $allowed_ratings = [
        0,
        '1',
        '2',
        '3',
        '4',
        '5'
    ];

// dubbele game voorkomen
// $query = 'SELECT * FROM games WHERE name = :name AND release_year = :release_year';

// $statement = $conn->prepare($query);

// $statement->execute([

//     ':release_year' => $releaseYear,
//     ':name' => $name
// ]);

// $dubbleGames = $statement->fetchall();


// Valideren 
    session_start();

//     $errors = [];
//     if($dubbleGames) {
//     $errors['duplicate'] = '* Deze game met dit releasejaar bestaat al';
// }

    if (empty($name)) {
    $errors['name'] = '*Game naam is verplicht';
}

    if (!filter_var($image, FILTER_VALIDATE_URL, true)) {

        $errors['image'] = '*Gebruik een geldige afbeelding URL';
    }

    if (!in_array($platform, $allowed_platform, true)) {
        $errors['platform'] = '*Kies een geldige platform';
    }

    if(empty($releaseYear) || !is_numeric($_POST['release_year']) || $_POST['release_year'] >= 2030 || $_POST['release_year'] <= 1980) {
        $errors['release_year'] = '*Kies een geldig jaartal';
    } 

    if(!in_array($rating, $allowed_ratings, true)) {
        $errors['rating'] = '*Kies een geldige rating';
    }

    if(!in_array($genre, $allowed_genre, true)) {
        $errors['genre'] = '*Kies een geldige genre';
    }

      if(!in_array($status, $allowed_status, true)) {
        $errors['status'] = '*Kies een geldige status';
    }

    if(strlen($note) > 280) {
        $errors['note'] = '*De notitie mag maximaal 280 tekens bevatten';
    }


    if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $_POST;

   header('Location: ../public_html/game-edit.php?id=' . $id);
    exit;

    }


    $query = '
    UPDATE games SET 
    name = :name, image = :image, platform = :platform, genre = :genre, release_year = :release_year, 
    status = :status, note = :note, recommended_by = :recommended_by, rating = :rating 

    WHERE
    id = :id
    ';

    $statement = $conn->prepare($query);

    $statement->execute([

    ':name' => $name,
    ':image' => $image,
    ':platform' => $platform,
    ':genre' => $genre,
    ':release_year' => $releaseYear,
    'status' => $status,
    ':note' => $note,
    ':recommended_by' => $recommended,
    ':rating' => $rating,
    ':id' => $id

    ]);

    header('location: ../public_html/games.php?actie=bijgewerkt');
    exit;


}


if($action == 'delete') {

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    exit('Ongeldig ID');
}

require_once '../config/conn.php';

$query = ' DELETE FROM games WHERE id = :id '; 

$statement = $conn->prepare($query);
$statement->execute([

':id' => $id
]);

header('location: ../public_html/games.php?actie=verwijderd');
exit;

}

?>