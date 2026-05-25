<?php

header('Content-Type: application/json');
include("../config/db.php");

$consultation_id = $_POST['consultation_id'];
$medicament_id = $_POST['medicament_id'];
$dosage = $_POST['dosage'];
$duree = $_POST['duree'];

$sql = "INSERT INTO prescriptions (consultation_id, medicament_id, dosage, duree) VALUES ('$consultation_id', '$medicament_id', '$dosage', '$duree')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Prescription ajoutée avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout de la prescription"]);
}

?>
