<?php

header('Content-Type: application/json');
include("../config/db.php");

$rendezvous_id = $_POST['rendezvous_id'];
$diagnostic = $_POST['diagnostic'];

$sql = "INSERT INTO consultations (rendezvous_id, diagnostic) VALUES ('$rendezvous_id', '$diagnostic')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Consultation ajoutée avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout de la consultation"]);
}

?>
