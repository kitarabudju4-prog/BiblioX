<?php
$host = "localhost";      // ton serveur
$user = "root";           // ton utilisateur MySQL
$password = "";           // ton mot de passe MySQL
$dbname = "bibliox";      // nom de ta base

// Connexion
$conn = new mysqli($host, $user, $password, $dbname);

// Vérifier la connexion
if($conn->connect_error){
    die("Erreur de connexion: " . $conn->connect_error);
}
?>
