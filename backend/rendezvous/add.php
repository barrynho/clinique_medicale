<?php

header('Content-Type: application/json');
include("../config/db.php");

$patient_id = $_POST['patient_id'];
$medecin_id = $_POST['medecin_id'];
date_default_timezone_set('Europe/Paris');
$date = $_POST['date'];
$time = $_POST['time'];
$motif = $_POST['motif'];

$date_rendezvous = date('Y-m-d H:i:s', strtotime("$date $time"));

$sql = "INSERT INTO rendezvous (patient_id, medecin_id, date_rendezvous, motif) VALUES ('$patient_id', '$medecin_id', '$date_rendezvous', '$motif')";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Rendez-vous ajouté avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de l'ajout du rendez-vous"]);
}

?>
