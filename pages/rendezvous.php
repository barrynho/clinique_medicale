<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rendez-vous</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
<div class="dashboard">
    <div class="sidebar">
        <div class="logo">Clinique</div>
        <ul>
            <li><a href="../dashboard.php"><i class='bx bxs-dashboard'></i><span>Dashboard</span></a></li>
            <li><a href="medecins.php"><i class='bx bxs-user'></i><span>Médecins</span></a></li>
            <li><a href="patients.php"><i class='bx bxs-user-detail'></i><span>Patients</span></a></li>
            <li><a href="rendezvous.php" class="active"><i class='bx bx-calendar'></i><span>Rendez-vous</span></a></li>
            <li><a href="consultations.php"><i class='bx bx-file'></i><span>Consultations</span></a></li>
            <li><a href="prescriptions.php"><i class='bx bx-receipt'></i><span>Prescriptions</span></a></li>
            <li><a href="medicaments.php"><i class='bx bx-capsule'></i><span>Médicaments</span></a></li>
            <li><a href="../backend/logout.php"><i class='bx bx-log-out'></i><span>Déconnexion</span></a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="topbar">
            <h1>Gestion des Rendez-vous</h1>
            <button class="add-btn" onclick="document.getElementById('rdvForm').reset(); document.getElementById('rdvModalTitle').textContent = 'Nouveau rendez-vous'; openModal('rdvModal');">Nouveau rendez-vous</button>
        </div>
        <div class="table-container">
            <h2>Liste des Rendez-vous</h2>
            <table>
                <thead><tr><th>Patient</th><th>Médecin</th><th>Date</th><th>Heure</th><th>Motif</th><th>Actions</th></tr></thead>
                <tbody id="rdvTable"></tbody>
            </table>
        </div>
    </div>
</div>
<div id="rdvModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('rdvModal')">&times;</span>
        <h2 id="rdvModalTitle">Nouveau rendez-vous</h2>
        <form id="rdvForm">
            <input type="hidden" id="rdvId">
            <div class="form-group"><label>Patient</label><select id="patientSelect" required></select></div>
            <div class="form-group"><label>Médecin</label><select id="medecinSelect" required></select></div>
            <div class="form-group"><label>Date</label><input type="date" id="rdvDate" required></div>
            <div class="form-group"><label>Heure</label><input type="time" id="rdvTime" required></div>
            <div class="form-group"><label>Motif</label><input type="text" id="motif"></div>
            <button type="submit" class="save-btn">Enregistrer</button>
        </form>
    </div>
</div>
<div id="alertMessage" class="alert-message"></div>
<script src="../js/app.js"></script>
</body>
</html>
