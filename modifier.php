<?php
session_start();
require 'connexion.php';

// Sécurité : seulement admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

// Vérifier qu'on a un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_books.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// Récupération des infos du livre
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();
$stmt->close();

if (!$book) {
    header("Location: admin_books.php");
    exit();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $cover_url = $book['cover_url'];

    // Upload nouvelle couverture si fournie
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] === 0) {
        $uploads_dir = "covers";
        if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0777, true);

        $filename = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES['cover']['name']);
        $target = $uploads_dir . "/" . $filename;

        if (move_uploaded_file($_FILES['cover']['tmp_name'], $target)) {
            $cover_url = $target;
        } else {
            $message = "❌ Impossible d'uploader la nouvelle couverture.";
        }
    }

    if (empty($message)) {
        $stmt = $conn->prepare("UPDATE books SET titre = ?, auteur = ?, description = ?, cover_url = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $titre, $auteur, $description, $cover_url, $id);
        if ($stmt->execute()) {
            $message = "✅ Livre mis à jour avec succès !";
            // Recharger les infos
            $book['titre'] = $titre;
            $book['auteur'] = $auteur;
            $book['description'] = $description;
            $book['cover_url'] = $cover_url;
            
             // Log dans history
            $history_stmt = $conn->prepare("INSERT INTO history (action, user) VALUES (?, ?)");
            $action = "Modification du livre '$titre' par l'admin";
            $user = $_SESSION['nom'];
            $history_stmt->bind_param("ss", $action, $user);
            $history_stmt->execute();
            $history_stmt->close();            
        } else {
            $message = "❌ Erreur base de données : " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="modify-book-page">
<div class="container">
    <h1>✏️ Modifier le livre</h1>
    <a href="admin_books.php" class="btn">⬅ Retour à la liste</a>

    <?php if(!empty($message)) echo "<p class='message'>$message</p>"; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="book-form">
        <label>Titre :</label>
        <input type="text" name="titre" value="<?= htmlspecialchars($book['titre']) ?>" required>

        <label>Auteur :</label>
        <input type="text" name="auteur" value="<?= htmlspecialchars($book['auteur']) ?>" required>

        <label>Description :</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($book['description']) ?></textarea>

        <label>Couverture actuelle :</label><br>
        <?php if(!empty($book['cover_url'])): ?>
            <img src="<?= htmlspecialchars($book['cover_url']) ?>" alt="Cover" style="width:150px; margin-bottom:0.5rem; border-radius:6px;">
        <?php else: ?>
            <p>Aucune couverture</p>
        <?php endif; ?>

        <label>Changer la couverture :</label>
        <input type="file" name="cover" accept="image/*">

        <button type="submit" class="btn">✅ Mettre à jour</button>
    </form>
</div>
</body>
</html>
