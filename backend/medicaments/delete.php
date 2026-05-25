<?php

header('Content-Type: application/json');
include("../config/db.php");

$id = $_POST['id'];

$sql = "DELETE FROM medicaments WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Médicament supprimé avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la suppression du médicament"]);
}

?>
