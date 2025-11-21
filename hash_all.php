<?php
// hash_all.php  — exécuter une seule fois puis supprimer
include 'connexion.php'; // adapte si ton fichier s'appelle différemment

echo "<pre>Starting hashing...\n";

// Récupère tous les users
$res = $conn->query("SELECT id, password FROM users");
if (!$res) {
    die("Erreur requête: " . $conn->error);
}
$cnt = 0;
while ($u = $res->fetch_assoc()) {
    $id = $u['id'];
    $pwd = $u['password'];

    // si ça ressemble déjà à un hash bcrypt / argon => skip
    if (preg_match('/^\$2y\$|^\$2a\$|^\$argon/', $pwd)) {
        echo "User {$id}: already hashed\n";
        continue;
    }

    // Re-hasher la valeur actuelle (on suppose qu'elle contient le mot de passe en clair)
    $newHash = password_hash($pwd, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $newHash, $id);
    if ($stmt->execute()) {
        echo "User {$id}: hashed ✅\n";
        $cnt++;
    } else {
        echo "User {$id}: error - " . $stmt->error . "\n";
    }
    $stmt->close();
}
echo "\nDone. {$cnt} password(s) hashed.\n</pre>";
