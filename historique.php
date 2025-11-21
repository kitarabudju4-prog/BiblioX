<?php
session_start();
require 'connexion.php';

// Sécurité : seulement admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

// Récupération historique
$result = $conn->query("SELECT * FROM history ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des actions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin_history-page">
<div class="container">
    <h1>📜 Historique des actions</h1>

    <table class="history-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Action</th>
                <th>Utilisateur</th>
                <th>Date / Heure</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows === 0): ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Aucune action enregistrée.</td>
                </tr>
            <?php else: ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['action']) ?></td>
                        <td><?= htmlspecialchars($row['user']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
