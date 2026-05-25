<?php

header('Content-Type: application/json');
include("../config/db.php");

$sql = "SELECT c.id, c.rendezvous_id, c.diagnostic, r.date_rendezvous, p.nom AS patient, m.nom AS medecin FROM consultations c JOIN rendezvous r ON c.rendezvous_id = r.id JOIN patients p ON r.patient_id = p.id JOIN medecins m ON r.medecin_id = m.id ORDER BY c.id DESC";
$result = mysqli_query($conn, $sql);
$consultations = [];
if($result){
    while($row = mysqli_fetch_assoc($result)){
        $consultations[] = $row;
    }
}
echo json_encode($consultations);

?>
