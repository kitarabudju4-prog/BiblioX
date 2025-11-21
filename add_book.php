<?php
session_start();
require 'connexion.php';

// Sécurité : seulement admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: authenticate.php");
    exit();
}

$message = "";

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($titre) || empty($auteur)) {
        $message = "❌ Les champs Titre et Auteur sont obligatoires !";
    } elseif (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] !== 0) {
        $message = "❌ Aucun fichier sélectionné ou erreur lors de l’upload.";
    } else {
        // --- Upload du fichier
        $uploads_dir = "fichiers";
        $covers_dir = "covers";

        if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0777, true);
        if (!is_dir($covers_dir)) mkdir($covers_dir, 0777, true);

        // Fichier ebook
        $file_ext = strtolower(pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION));
        $allowed_files = ['pdf','epub','txt'];
        if (!in_array($file_ext, $allowed_files)) {
            $message = "❌ Format non autorisé. Seuls PDF/EPUB/TXT sont acceptés.";
        } else {
            $filename = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES['fichier']['name']);
            $target = $uploads_dir . "/" . $filename;

            if (move_uploaded_file($_FILES['fichier']['tmp_name'], $target)) {

                // Couverture (optionnelle)
                $cover_url = null;
                if (isset($_FILES['cover']) && $_FILES['cover']['error'] === 0) {
                    $cover_ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
                    $allowed_covers = ['jpg','jpeg','png','gif'];
                    if (in_array($cover_ext, $allowed_covers)) {
                        $cover_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES['cover']['name']);
                        $cover_target = $covers_dir . "/" . $cover_name;
                        if (move_uploaded_file($_FILES['cover']['tmp_name'], $cover_target)) {
                            $cover_url = $cover_target;
                        }
                    }
                }

                // Insertion en base
                $stmt = $conn->prepare("INSERT INTO books (titre, auteur, description, fichier, cover_url) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $titre, $auteur, $description, $filename, $cover_url);

                if ($stmt->execute()) {
                    $message = "✅ Livre ajouté avec succès !";

                     // Enregistrer dans history
                    $history_stmt = $conn->prepare("INSERT INTO history (action, user) VALUES (?, ?)");
                    $action = "Ajout du livre '$titre' par l'admin";
                    $user = $_SESSION['nom'];
                    $history_stmt->bind_param("ss", $action, $user);
                    $history_stmt->execute();
                    $history_stmt->close();
                } else {
                    $message = "❌ Erreur base de données : " . $stmt->error;
                }

                $stmt->close();

            } else {
                $message = "❌ Impossible de déplacer le fichier uploadé.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin_books">
<div class="container add-book">
    <h1>➕ Ajouter un livre</h1>
    <a href="admin_books.php" class="btn">⬅ Retour</a>

    <?php if (!empty($message)): ?>
        <p class="<?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data" class="form-card-horizontal">
        <div class="form-left">
            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" required>

            <label for="auteur">Auteur</label>
            <input type="text" name="auteur" id="auteur" required>

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="6" placeholder="Résumé du livre"></textarea>
        </div>

        <div class="form-right">
            <label for="fichier">Fichier (PDF/EPUB/TXT)</label>
            <input type="file" name="fichier" id="fichier" accept=".pdf,.epub,.txt" required>

            <label for="cover">Couverture (optionnelle)</label>
            <input type="file" name="cover" id="cover" accept=".jpg,.jpeg,.png,.gif">

            <button type="submit" class="btn btn-success">✅ Ajouter</button>
        </div>
    </form>
</div>
</body>
</html>
