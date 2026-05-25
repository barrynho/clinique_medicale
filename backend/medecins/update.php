<?php

include("../config/db.php");

$id = $_POST['id'];
$nom = $_POST['nom'];
$specialite = $_POST['specialite'];
$telephone = $_POST['telephone'];

$sql = "UPDATE medecins SET nom='$nom', specialite='$specialite', telephone='$telephone' WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Médecin mis à jour avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la mise à jour"]);
}

?>
