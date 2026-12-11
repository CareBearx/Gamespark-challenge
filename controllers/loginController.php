<?php 

$action = $_POST['action'] ?? '';


if($action == 'login') {

session_start();


$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($username) || empty($password)) {

    header('Location:' . $base_url . '/public_html/views/items/login.php?msg=Onjuiste inloggegevens');
    exit;
}



require_once '../models/userModel.php';


if ($statement->rowCount() < 1) {

   header('Location:' . $base_url . '/public_html/views/items/login.php?msg=Onjuiste inloggegevens');
    exit;
}


if(!password_verify($password, $user['password'])) {

    header('Location:' . $base_url . '/public_html/views/items/login.php?msg=Onjuiste inloggegevens');
    exit;
}


$_SESSION['user_id'] = $user['id'];

header('Location:' . $base_url . '/public_html/views/items/logout.php?actie=ingelogd');
exit;

}


if ($action == 'logout') {

    session_start();

    session_unset();
    session_destroy();

    header('Location: ../public_html/views/items/login.php?actie=uitgelogd');
    exit;
}

