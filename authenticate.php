<?php
session_start();
include("connexion.php");

$action = isset($_GET['action']) ? $_GET['action'] : 'login';
$message = "";

// ----- LOGIN ----- 
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // on récupère id, hash et role en une seule requête
    $stmt = $conn->prepare("SELECT id, password, nom, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $hashedPassword = $row['password'];
        $role = $row['role'];

        if (password_verify($password, $hashedPassword)) {
            // connexion OK : on stocke l'id et le rôle en session
            $_SESSION['user_id'] = $id;
            $_SESSION['role'] = $role;
            $_SESSION['nom'] = $row['name'];
            // redirection selon rôle
            if (isset($role) && $role === 'admin') {
                header("Location: admin.php");
                exit();
            } else {
                header("Location: catalogue.php");
                exit();
            }
        } else {
            $message = "❌ Mot de passe incorrect.";
        }
    } else {
        $message = "❌ Aucun compte trouvé avec cet email.";
    }
    $stmt->close();
}

// ----- REGISTER -----
if (isset($_POST['register'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Vérifier si email déjà utilisé
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "⚠️ Cet email est déjà utilisé.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (nom, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nom, $email, $password);
        if ($stmt->execute()) {
            $message = "✅ Inscription réussie ! Connectez-vous maintenant.";
            $action = "login";
        } else {
            $message = "❌ Erreur lors de l'inscription.";
        }
        $stmt->close();
    }
    $check->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>BiblioX - Authentification</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="authenticate-page">
    <a href="index.html" class="back-btn">Retour à l'accueil</a>
    <div class="auth-box">
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <?php if ($action == "login"): ?>
            <h2>Connexion</h2>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit" name="login">Se connecter</button>
            </form>
            <div class="switch">
                Pas encore de compte ? <a href="authenticate.php?action=register">Inscrivez-vous</a>
            </div>

        <?php else: ?>
            <h2>Inscription</h2>
            <form method="POST">
                <input type="text" name="nom" placeholder="Nom d'utilisateur" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit" name="register">S'inscrire</button>
            </form>
            <div class="switch">
                Déjà inscrit ? <a href="authenticate.php?action=login">Connectez-vous</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
