<?php
session_start();
require 'connexion.php';

// Sécurité : seulement admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

// Recherche
$search = '';
if(isset($_GET['search']) && !empty($_GET['search'])){
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE nom LIKE ? OR email LIKE ? ORDER BY id DESC");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin_users-page">
<div class="container">
    <h1>👥 Utilisateurs inscrits</h1>

    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Rechercher un nom ou email" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔍 Rechercher</button>
    </form>

    <table class="users-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Date inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows === 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Aucun utilisateur trouvé.</td>
                </tr>
            <?php else: ?>
                <?php while($user = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['nom']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                        <td><?= htmlspecialchars($user['date_inscription']) ?></td>
                        <td>
                            <a href="modifier.php?id=<?= $user['id'] ?>" class="btn btn-info btn-small">✏️ Modifier</a>
                            <a href="supprimer.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-small" onclick="return confirm('Supprimer cet utilisateur ?')">🗑️ Supprimer</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
