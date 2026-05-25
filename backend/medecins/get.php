<?php

include("../config/db.php");

$sql = "SELECT * FROM medecins";
$result = mysqli_query($conn, $sql);

$medecins = [];

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $medecins[] = $row;
    }
}

echo json_encode($medecins);

?>
