<?php

include("../config/db.php");

$id = $_GET['id'];

$sql = "DELETE FROM medecin WHERE MedecinID='$id'";

if(mysqli_query($conn, $sql)){

    echo "deleted";

}else{

    echo "error";

}

?>