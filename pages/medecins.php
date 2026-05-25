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
    <title>Médecins</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
<div class="dashboard">
    <div class="sidebar">
        <div class="logo">Clinique</div>
        <ul>
            <li><a href="../dashboard.php"><i class='bx bxs-dashboard'></i><span>Dashboard</span></a></li>
            <li><a href="medecins.php" class="active"><i class='bx bxs-user'></i><span>Médecins</span></a></li>
            <li><a href="patients.php"><i class='bx bxs-user-detail'></i><span>Patients</span></a></li>
            <li><a href="rendezvous.php"><i class='bx bx-calendar'></i><span>Rendez-vous</span></a></li>
            <li><a href="consultations.php"><i class='bx bx-file'></i><span>Consultations</span></a></li>
            <li><a href="prescriptions.php"><i class='bx bx-receipt'></i><span>Prescriptions</span></a></li>
            <li><a href="medicaments.php"><i class='bx bx-capsule'></i><span>Médicaments</span></a></li>
            <li><a href="../backend/logout.php"><i class='bx bx-log-out'></i><span>Déconnexion</span></a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="topbar">
            <h1>Gestion des Médecins</h1>
            <button class="add-btn" onclick="document.getElementById('doctorForm').reset(); document.getElementById('modalTitle').textContent = 'Ajouter médecin'; openModal('doctorModal');">Ajouter médecin</button>
        </div>
        <div class="table-container">
            <h2>Liste des Médecins</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Nom</th><th>Spécialité</th><th>Téléphone</th><th>Actions</th></tr>
                </thead>
                <tbody id="doctorTable"></tbody>
            </table>
        </div>
    </div>
</div>
<div id="doctorModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('doctorModal')">&times;</span>
        <h2 id="modalTitle">Ajouter médecin</h2>
        <form id="doctorForm">
            <input type="hidden" id="doctorId">
            <div class="form-group"><label>Nom</label><input type="text" id="nom" required></div>
            <div class="form-group"><label>Spécialité</label><input type="text" id="specialite" required></div>
            <div class="form-group"><label>Téléphone</label><input type="text" id="telephone" required></div>
            <button type="submit" class="save-btn">Enregistrer</button>
        </form>
    </div>
</div>
<div id="alertMessage" class="alert-message"></div>
<script src="../js/app.js"></script>
</body>
</html>
