<?php

include("../config/db.php");

$id = $_POST['id'];

$sql = "DELETE FROM medecins WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Médecin supprimé avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la suppression"]);
}

?>
