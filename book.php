<?php
session_start();
require 'connexion.php';

// Vérif si ID existe
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: catalogue.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    echo "❌ Livre introuvable.";
    exit();
}

// Compter les téléchargements depuis la table downloads
$download_stmt = $conn->prepare("SELECT COUNT(*) as download_count FROM downloads WHERE book_id = ?");
$download_stmt->bind_param("i", $id);
$download_stmt->execute();
$download_result = $download_stmt->get_result();
$download_data = $download_result->fetch_assoc();
$download_count = $download_data['download_count'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['titre']) ?> - Détails</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="book-page">

<div class="container">
    <div class="book-details">
        <!-- Image couverture -->
        <div class="cover-box">
            <?php if (!empty($book['cover_url'])): ?>
                <img src="<?= htmlspecialchars($book['cover_url']) ?>" alt="Couverture de <?= htmlspecialchars($book['titre']) ?>" class="book-cover-large">
            <?php else: ?>
                <div class="no-cover-large">Pas de couverture</div>
            <?php endif; ?>
        </div>

        <!-- Infos du livre -->
        <div class="info-box">
            <h1><?= htmlspecialchars($book['titre']) ?></h1>
            <p><strong>Auteur :</strong> <?= htmlspecialchars($book['auteur']) ?></p>
            <?php if (!empty($book['description'])): ?>
                <p class="description"><?= nl2br(htmlspecialchars($book['description'])) ?></p>
            <?php else: ?>
                <p class="description">Aucune description disponible.</p>
            <?php endif; ?>

        <div class="extra-info">
           <h3>Infos supplémentaires</h3>
           <ul>
              <li><strong>Date d'ajout :</strong> <?= htmlspecialchars($book['date'] ?? "Non disponible"); ?></li>
              <li><strong>Nombre de téléchargements :</strong> <?= $download_count; ?></li>
              <!-- <li><strong>Catégorie :</strong> <?= htmlspecialchars($book['categorie'] ?? "Non spécifiée"); ?></li> -->
            </ul>
        </div> <br>
    

            <!-- Bouton téléchargement -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="download.php?id=<?= $book['id'] ?>" class="btn btn-primary">📥 Télécharger</a>
            <?php else: ?>
                <a href="authenticate.php" class="btn btn-secondary">📥 Télécharger</a>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
