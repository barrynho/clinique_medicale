<?php

header('Content-Type: application/json');
include("../config/db.php");

$sql = "SELECT r.id, r.patient_id, r.medecin_id, p.nom as patient, m.nom as medecin, r.date_rendezvous, r.motif FROM rendezvous r JOIN patients p ON r.patient_id = p.id JOIN medecins m ON r.medecin_id = m.id ORDER BY r.date_rendezvous DESC";
$result = mysqli_query($conn, $sql);
$rendezvous = [];
if($result){
    while($row = mysqli_fetch_assoc($result)){
        $rendezvous[] = $row;
    }
}
echo json_encode($rendezvous);

?>
