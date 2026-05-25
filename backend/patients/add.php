<?php

include("../config/db.php");

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$telephone = $_POST['telephone'];

$sql = "INSERT INTO patients (nom, prenom, email, telephone) VALUES ('$nom', '$prenom', '$email', '$telephone')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Patient ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout"]);
}

?>
