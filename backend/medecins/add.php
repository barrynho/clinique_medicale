<?php

include("../config/db.php");

$nom = $_POST['nom'];
$specialite = $_POST['specialite'];
$telephone = $_POST['telephone'];

$sql = "INSERT INTO medecins (nom, specialite, telephone) VALUES ('$nom', '$specialite', '$telephone')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Médecin ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout"]);
}

?>
