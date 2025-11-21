<?php
include 'connexion.php';
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // on récupère le fichier associé
    $sql = "SELECT fichier FROM books WHERE id = $id";
    $result = $conn->query($sql);
    if ($row = $result->fetch_assoc()) {
        $filePath = "fichiers/" . $row['fichier'];
        if (file_exists($filePath)) {
            unlink($filePath); // supprime le fichier
        }
    }
    // on supprime de la DB
    $conn->query("DELETE FROM books WHERE id = $id");

    // Enregistrer dans history
$action = "Suppression du livre '$titre'";
$user = $_SESSION['nom'];
$history_stmt = $conn->prepare("INSERT INTO history (action, user) VALUES (?, ?)");
$history_stmt->bind_param("ss", $action, $user);
$history_stmt->execute();
$history_stmt->close();

}
header("Location: admin_books.php");
exit();
?>
