<?php

// Database verbinding
require_once '../config/conn.php';

if($action == 'create') {
// dubbele game voorkomen
$query = 'SELECT * FROM games WHERE name = :name AND release_year = :release_year';

$statement = $conn->prepare($query);

$statement->execute([

    ':release_year' => $releaseYear,
    ':name' => $name
]);

$dubbleGames = $statement->fetchall();

if (!$dubbleGames) {
$query = '
INSERT INTO games 
(name, image, platform, genre, release_year, status, note, recommended_by, rating) 

VALUES 
(:name, :image, :platform, :genre, :release_year, :status, :note, :recommended_by, :rating)';

$statement = $conn->prepare($query);

$statement->execute([

    ':name' => $name,
    ':image' => $image,
    ':platform' => $platform,
    ':genre' => $genres,
    ':release_year' => $releaseYear,
    'status' => $status,
    ':note' => $note,
    ':recommended_by' => $recommended,
    ':rating' => $rating

]);

}
}

if ($action == 'edit') {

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

}


if($action == 'delete') {

$query = ' DELETE FROM games WHERE id = :id '; 

$statement = $conn->prepare($query);
$statement->execute([

':id' => $id
]);

}


if($action == 'wishlist') {
// dubbele game voorkomen;

$query = '
INSERT INTO games 
(name, image, platform, genre, release_year, status, note, recommended_by, rating) 

VALUES 
(:name, :image, :platform, :genre, :release_year, :status, :note, :recommended_by, :rating)';

$statement = $conn->prepare($query);

$statement->execute([

    ':name' => $name,
    ':image' => $image,
    ':platform' => $platform,
    ':genre' => $genres,
    ':release_year' => $releaseYear,
    'status' => $status,
    ':note' => $note,
    ':recommended_by' => $recommended,
    ':rating' => $rating

]);

}
?>