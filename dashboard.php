<?php

session_start();

if(!isset($_SESSION['admin'])){

    header("Location: index.php");

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            Clinique
        </div>

        <ul>

            <li>
                <a href="dashboard.php" class="active">
                    <i class='bx bxs-dashboard'></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="pages/medecins.php">
                    <i class='bx bxs-user'></i>
                    <span>Médecins</span>
                </a>
            </li>

            <li>
                <a href="pages/patients.php">
                    <i class='bx bxs-user-detail'></i>
                    <span>Patients</span>
                </a>
            </li>

            <li>
                <a href="pages/rendezvous.php">
                    <i class='bx bx-calendar'></i>
                    <span>Rendez-vous</span>
                </a>
            </li>

            <li>
                <a href="pages/consultations.php">
                    <i class='bx bx-file'></i>
                    <span>Consultations</span>
                </a>
            </li>

            <li>
                <a href="pages/prescriptions.php">
                    <i class='bx bx-receipt'></i>
                    <span>Prescriptions</span>
                </a>
            </li>

            <li>
                <a href="pages/medicaments.php">
                    <i class='bx bx-capsule'></i>
                    <span>Médicaments</span>
                </a>
            </li>

            <li>
                <a href="backend/logout.php">
                    <i class='bx bx-log-out'></i>
                    <span>Déconnexion</span>
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN -->

    <div class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Dashboard</h1>

            <div class="search-box">
                <input type="text" placeholder="Rechercher...">
            </div>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card">
                <h3>Médecins</h3>
                <h1>12</h1>
            </div>

            <div class="card">
                <h3>Patients</h3>
                <h1>45</h1>
            </div>

            <div class="card">
                <h3>Rendez-vous</h3>
                <h1>18</h1>
            </div>

            <div class="card">
                <h3>Consultations</h3>
                <h1>25</h1>
            </div>

        </div>

        <!-- TABLE -->

        <div class="table-container">

            <h2>Activités Récentes</h2>

            <table>

                <thead>

                    <tr>
                        <th>Patient</th>
                        <th>Médecin</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>Barry</td>
                        <td>Dr Jean</td>
                        <td>12/08/2025</td>
                        <td>Consultation</td>
                    </tr>

                    <tr>
                        <td>Alice</td>
                        <td>Dr Paul</td>
                        <td>13/08/2025</td>
                        <td>Rendez-vous</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>