<?php

include("../config/db.php");

$nom = $_POST['nom'];
$specialite = $_POST['specialite'];
$telephone = $_POST['telephone'];

$sql = "INSERT INTO medecin
(Nom, Specialite, Telephone)

VALUES

('$nom', '$specialite', '$telephone')";

if(mysqli_query($conn, $sql)){

    echo "success";

}else{

    echo "error";

}

?>