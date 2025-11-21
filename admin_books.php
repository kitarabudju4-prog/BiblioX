<?php
session_start();
require 'connexion.php';

// Sécurité admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

// Récupération des livres
$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des livres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin_books">

<div class="container">
    <h1>📚 Gestion des livres</h1>

    <!-- Barre de navigation admin -->
<nav class="admin-nav">
    <ul>
        <li><a href="admin.php">Tableau de Bord</a></li>
        <li><a href="admin_books.php" class="active">📚 Livres</a></li>
        <li><a href="users.php">👥 Utilisateurs</a></li>
        <li><a href="historique.php">📜 Historique</a></li>
        <li><a href="add_book.php">⬆️ Uploader</a></li>
        <li><a href="logout.php">🚪 Déconnexion</a></li>
    </ul>
</nav>
    <br>
    <div class="books-cards">
        <?php while ($book = $result->fetch_assoc()): ?>
        <div class="book-card">
            <?php if (!empty($book['cover_url'])): ?>
                <img src="<?= htmlspecialchars($book['cover_url']) ?>" alt="Cover <?= htmlspecialchars($book['titre']) ?>">
            <?php else: ?>
                <div class="no-cover">No Cover</div>
            <?php endif; ?>
            <h2><?= htmlspecialchars($book['titre']) ?></h2>
            <p class="author">Auteur: <?= htmlspecialchars($book['auteur']) ?></p>
           
            <!-- <?php if(!empty($book['description'])): ?>
                <p class="description"><?= htmlspecialchars(substr($book['description'],0,150)) ?>...</p>
            <?php endif; ?> -->
            

            <div class="actions">
                <a href="modifier.php?id=<?= $book['id'] ?>" class="btn">✏️ Modifier</a>
                <a href="supprimer.php?id=<?= $book['id'] ?>" class="btn" onclick="return confirm('Supprimer ce livre ?')">🗑️ Supprimer</a>
                <a href="voir.php?id=<?= $book['id'] ?>" class="btn">👀 Voir</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
