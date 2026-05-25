<?php

header('Content-Type: application/json');
include("../config/db.php");

$id = $_POST['id'];
$patient_id = $_POST['patient_id'];
$medecin_id = $_POST['medecin_id'];
$date = $_POST['date'];
$time = $_POST['time'];
$motif = $_POST['motif'];

$date_rendezvous = date('Y-m-d H:i:s', strtotime("$date $time"));

$sql = "UPDATE rendezvous SET patient_id='$patient_id', medecin_id='$medecin_id', date_rendezvous='$date_rendezvous', motif='$motif' WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Rendez-vous mis à jour avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la mise à jour du rendez-vous"]);
}

?>
