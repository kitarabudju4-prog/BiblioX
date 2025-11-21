<?php
session_start();
require 'connexion.php';

// Vérif sécurité
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

// Vérif si id est présent
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID manquant !");
}

$id = intval($_GET['id']);

// Préparer et exécuter la requête
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Vérif si le livre existe
if ($result->num_rows === 0) {
    die("❌ Livre introuvable !");
}

$book = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Voir le livre</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .book-details {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        .book-details h2 {
            margin-bottom: 15px;
            color: #007bff;
        }
        .book-details p {
            margin: 10px 0;
            font-size: 1rem;
        }
        .back-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .back-btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="book-details">
        <h2>📖 <?= htmlspecialchars($book['titre']) ?></h2>
        <p><strong>Auteur :</strong> <?= htmlspecialchars($book['auteur']) ?></p>
        <p><strong>Description :</strong><br> <?= nl2br(htmlspecialchars($book['description'])) ?></p>
        <p><strong>Date d’ajout :</strong> <?= $book['date'] ?></p>

        <a href="admin_books.php" class="back-btn">⬅ Retour</a>
    </div>
</body>
</html>
