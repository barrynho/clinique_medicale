<?php

header('Content-Type: application/json');
include("../config/db.php");

$id = $_POST['id'];
$nom = $_POST['nom'];
$dosage = $_POST['dosage'];
$prix = $_POST['prix'];

$sql = "UPDATE medicaments SET nom='$nom', dosage='$dosage', prix='$prix' WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Médicament mis à jour avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la mise à jour du médicament"]);
}

?>
