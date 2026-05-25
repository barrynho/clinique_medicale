<?php

header('Content-Type: application/json');
include("../config/db.php");

$id = $_POST['id'];
$consultation_id = $_POST['consultation_id'];
$medicament_id = $_POST['medicament_id'];
$dosage = $_POST['dosage'];
$duree = $_POST['duree'];

$sql = "UPDATE prescriptions SET consultation_id='$consultation_id', medicament_id='$medicament_id', dosage='$dosage', duree='$duree' WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Prescription mise à jour avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la mise à jour de la prescription"]);
}

?>
