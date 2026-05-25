<?php

include("../config/db.php");

$sql = "SELECT * FROM patients";
$result = mysqli_query($conn, $sql);

$patients = [];

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $patients[] = $row;
    }
}

echo json_encode($patients);

?>
