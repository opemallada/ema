<?php
session_start();

// Si déjà connecté, rediriger vers la page des documents
if (isset($_SESSION['coordination_logged_in']) && $_SESSION['coordination_logged_in'] === true) {
    header("Location: documents.php");
    exit();
}

// Liste des identifiants de la coordination (à stocker idéalement en BDD ou fichier sécurisé)
$users = [
    "coordo" => "MotDePasse123",  // Exemple : identifiant => mot de passe
];

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username] === $password) {
        // Connexion réussie
        $_SESSION['coordination_logged_in'] = true;
        $_SESSION['coordination_user'] = $username;
        header("Location: documents.php");
        exit();
    } else {
        $error = "Identifiant ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion Coordination - Enfance Missionnaire</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f9; display:flex; justify-content:center; align-items:center; height:100vh; }
.container { background:#fff; padding:40px; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
h2 { text-align:center; color:#006400; margin-bottom:20px; }
input { width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc; }
button { width:100%; padding:10px; background:#006400; color:#fff; border:none; border-radius:5px; font-size:16px; cursor:pointer; }
button:hover { background:#228B22; }
.error { color:red; text-align:center; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
    <h2>Connexion Coordination</h2>
    <?php if ($error) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Identifiant" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>
</div>
</body>
</html>
S