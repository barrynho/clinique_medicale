<?php

include("backend/config/db.php");

// Créer la table admin si elle n'existe pas
$sql_admin = "CREATE TABLE IF NOT EXISTS admin (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

// Créer la table medecins si elle n'existe pas
$sql_medecins = "CREATE TABLE IF NOT EXISTS medecins (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    specialite VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) NOT NULL
)";

// Créer la table patients si elle n'existe pas
$sql_patients = "CREATE TABLE IF NOT EXISTS patients (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) NOT NULL
)";

// Créer la table rendez-vous si elle n'existe pas
$sql_rendezvous = "CREATE TABLE IF NOT EXISTS rendezvous (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    patient_id INT(11) NOT NULL,
    medecin_id INT(11) NOT NULL,
    date_rendezvous DATETIME NOT NULL,
    motif TEXT,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (medecin_id) REFERENCES medecins(id)
)";

// Créer la table consultations si elle n'existe pas
$sql_consultations = "CREATE TABLE IF NOT EXISTS consultations (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    rendezvous_id INT(11) NOT NULL,
    diagnostic TEXT,
    FOREIGN KEY (rendezvous_id) REFERENCES rendezvous(id) ON DELETE CASCADE
)";

// Créer la table medicaments si elle n'existe pas
$sql_medicaments = "CREATE TABLE IF NOT EXISTS medicaments (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    dosage VARCHAR(100),
    prix DECIMAL(10, 2)
)";

// Créer la table prescriptions si elle n'existe pas
$sql_prescriptions = "CREATE TABLE IF NOT EXISTS prescriptions (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    consultation_id INT(11) NOT NULL,
    medicament_id INT(11) NOT NULL,
    dosage VARCHAR(100),
    duree INT(11),
    FOREIGN KEY (consultation_id) REFERENCES consultations(id),
    FOREIGN KEY (medicament_id) REFERENCES medicaments(id)
)";

// Exécuter les requêtes
$queries = [$sql_admin, $sql_medecins, $sql_patients, $sql_rendezvous, $sql_consultations, $sql_medicaments, $sql_prescriptions];

foreach($queries as $query) {
    if(!mysqli_query($conn, $query)) {
        echo "Erreur création table: " . mysqli_error($conn);
    }
}

// Insérer un utilisateur admin par défaut si la table est vide
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM admin");
$row = mysqli_fetch_assoc($result);

if($row['count'] == 0) {
    $admin_username = "admin";
    $admin_password = "1234";
    $sql_insert = "INSERT INTO admin (username, password) VALUES ('$admin_username', '$admin_password')";
    if(mysqli_query($conn, $sql_insert)) {
        echo "Base de données initialisée avec succès ! Identifiants: admin / 1234";
    }
}

?>
