<?php

header('Content-Type: application/json');
include("../config/db.php");

$sql = "SELECT * FROM medicaments ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$medicaments = [];
if($result){
    while($row = mysqli_fetch_assoc($result)){
        $medicaments[] = $row;
    }
}
echo json_encode($medicaments);

?>
