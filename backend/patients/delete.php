<?php

include("../config/db.php");

$id = $_POST['id'];

$sql = "DELETE FROM patients WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    echo json_encode(["success" => true, "message" => "Patient supprimé avec succès"]);
} else {
    echo json_encode(["success" => false, "message" => "Erreur lors de la suppression"]);
}

?>
