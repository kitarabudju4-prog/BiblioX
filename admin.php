<?php
session_start();
require 'connexion.php';

// Vérification du rôle admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

// Récupération du nom de l'admin
$adminName = isset($_SESSION['username']) ? $_SESSION['username'] : "Admin";

// Requêtes simples pour les stats
$result_books = $conn->query("SELECT COUNT(*) as total FROM books");
$total_books = $result_books->fetch_assoc()['total'];

$result_users = $conn->query("SELECT COUNT(*) as total FROM users");
$total_users = $result_users->fetch_assoc()['total'];

// Dernières actions (exemple basique : derniers 5 livres ajoutés)
$result_logs = $conn->query("SELECT titre, date FROM books ORDER BY date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-page">

<div class="sidebar">
    <h2>⚙️ Admin</h2>
    <a href="admin_books.php">📚 Gérer les livres</a>
    <a href="users.php">👥 Utilisateurs</a>
    <a href="historique.php">📜 Historique</a>
    <a href="add_book.php">⬆️ Uploader fichier</a>
    <a href="logout.php">🚪 Déconnexion</a>
</div>

<div class="content">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <strong><?php echo htmlspecialchars($adminName); ?></strong></p>

    <div class="card">
        <h2>📊 Statistiques</h2>
        <p>Total de livres : <strong><?php echo $total_books; ?></strong></p>
        <p>Total d’utilisateurs : <strong><?php echo $total_users; ?></strong></p>
    </div>

    <div class="card">
        <h2>🕒 Dernières actions</h2>
        <?php if ($result_logs->num_rows > 0): ?>
            <ul>
                <?php while($row = $result_logs->fetch_assoc()): ?>
                    <li>📖 <?php echo htmlspecialchars($row['titre']); ?> (<?php echo $row['date']; ?>)</li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>Aucune action récente.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
