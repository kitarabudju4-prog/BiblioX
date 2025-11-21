<?php
session_start();
include 'connexion.php'; // Connexion à la BDD

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['user_id'])){
    $_SESSION['message'] = "Connectez-vous pour télécharger ce livre.";
    $_SESSION['message_type'] = "error";
    header("Location: authenticate.php");
    exit();
}

// Vérifier si l'ID du livre est fourni
if(!isset($_GET['id']) || empty($_GET['id'])){
    $_SESSION['message'] = "ID du livre manquant.";
    $_SESSION['message_type'] = "error";
    header("Location: catalogue.php");
    exit();
}

$book_id = intval($_GET['id']);

// Vérifier que le livre existe dans la BDD
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    $_SESSION['message'] = "Livre introuvable.";
    $_SESSION['message_type'] = "error";
    header("Location: catalogue.php");
    exit();
}

$book = $result->fetch_assoc();

// Chemin sécurisé du fichier
$file_path = 'fichiers/' . $book['fichier']; // Assure-toi que 'file_name' contient le nom exact du fichier

if(!file_exists($file_path)){
    $_SESSION['message'] = "Le fichier n'existe pas sur le serveur.";
    $_SESSION['message_type'] = "error";
    header("Location: catalogue.php");
    exit();
}
 // Log dans history
$history_stmt = $conn->prepare("INSERT INTO history (action, user) VALUES (?, ?)");
$action = "Téléchargement du livre '{$book['titre']}'";
$user = $_SESSION['nom'];
$history_stmt->bind_param("ss", $action, $user);
$history_stmt->execute();
$history_stmt->close();

// Optionnel : enregistrer le téléchargement dans une table logs

$stmt_log = $conn->prepare("INSERT INTO downloads (user_id, book_id, date_download) VALUES (?, ?, NOW())");
$stmt_log->bind_param("ii", $_SESSION['user_id'], $book_id);
$stmt_log->execute();


// Tout est bon, préparer le téléchargement
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($file_path));

readfile($file_path);
exit();
?>
