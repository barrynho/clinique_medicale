<?php

header('Content-Type: application/json');
include("../config/db.php");

$id = $_POST['id'];

$sql = "DELETE FROM prescriptions WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Prescription supprimée avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la suppression de la prescription"]);
}

?>
