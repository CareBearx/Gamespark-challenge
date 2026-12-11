<?php 

require_once '../config/conn.php';

$query = '

SELECT * FROM users WHERE username = :username;

';

$statement = $conn->prepare($query);

$statement->execute([

':username' => $username

]);

$user = $statement->fetch();


?>