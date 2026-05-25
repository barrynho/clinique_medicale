<?php

header('Content-Type: application/json');
include("../config/db.php");

$nom = $_POST['nom'];
$dosage = $_POST['dosage'];
$prix = $_POST['prix'];

$sql = "INSERT INTO medicaments (nom, dosage, prix) VALUES ('$nom', '$dosage', '$prix')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Médicament ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout du médicament"]);
}

?>
