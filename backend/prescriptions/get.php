<?php

header('Content-Type: application/json');
include("../config/db.php");

$sql = "SELECT p.id, p.consultation_id, p.medicament_id, p.dosage, p.duree, m.nom AS medicament, c.rendezvous_id, r.date_rendezvous FROM prescriptions p JOIN medicaments m ON p.medicament_id = m.id JOIN consultations c ON p.consultation_id = c.id JOIN rendezvous r ON c.rendezvous_id = r.id ORDER BY p.id DESC";
$result = mysqli_query($conn, $sql);
$prescriptions = [];
if($result){
    while($row = mysqli_fetch_assoc($result)){
        $prescriptions[] = $row;
    }
}
echo json_encode($prescriptions);

?>