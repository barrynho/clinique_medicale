<?php

header('Content-Type: application/json');
include("../config/db.php");

$id = $_POST['id'];
$rendezvous_id = $_POST['rendezvous_id'];
$diagnostic = $_POST['diagnostic'];

$sql = "UPDATE consultations SET rendezvous_id='$rendezvous_id', diagnostic='$diagnostic' WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Consultation mise à jour avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la mise à jour de la consultation"]);
}

?>
