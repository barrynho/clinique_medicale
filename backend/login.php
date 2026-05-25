<?php

session_start();

include("config/db.php");

 $username = mysqli_real_escape_string($conn, $_POST['username']);
 $password = mysqli_real_escape_string($conn, $_POST['password']);

$sql = "SELECT * FROM admin
WHERE username='$username'
AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $_SESSION['admin'] = $username;
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(["success" => true, "message" => "Connexion réussie, redirection...", "redirect" => "dashboard.php"]);
        exit();
    }

    header("Location: ../dashboard.php");
    exit();

}else{
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(["success" => false, "message" => "Nom utilisateur ou mot de passe incorrect"]);
        exit();
    }

    echo "Nom utilisateur ou mot de passe incorrect";

}

?>