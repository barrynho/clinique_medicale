<?php

// Use environment variables when available (for production on Render)
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'clinique_medicale';
$port = getenv('DB_PORT') ?: 3306;

$conn = mysqli_connect($host, $user, $password, $dbname, $port);

if(!$conn){
    error_log('DB connection error: ' . mysqli_connect_error());
    die('Erreur connexion base de données');
}

?>