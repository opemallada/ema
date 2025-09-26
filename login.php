<?php
session_start();
require_once 'db.php';

$groupes = [
    "Samuel" => "sam@2025",
    "Lecteurs Juniors" => "Ljuniors25",
    "Chorale des enfants" => "Chorale25!",
    "MADEB" => "Madeb2025",
    "Notre Dame de Fatima" => "Ndf2025!",
    "Légion de Marie" => "LegionM25",
    "Scout" => "Scout2025!",
    "Maman chérie" => "Maman@25",
    "Coordination" => "Coord2025"
];

function logAction($pdo, $groupe, $action, $details='') {
    $stmt = $pdo->prepare("INSERT INTO historique (groupe, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$groupe, $action, $details]);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $groupe = trim($_POST['groupe']);
    $password = trim($_POST['password']);

    if (array_key_exists($groupe, $groupes) && $password === $groupes[$groupe]) {
        $_SESSION['groupe'] = $groupe;
        logAction($pdo, $groupe, "Connexion", "Le groupe s'est connecté");

        if ($groupe === "Coordination") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        $error = "Nom de groupe ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - EMA</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }

    body {
        font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(to bottom, #e6ffe6, #f0f8ff);
        display:flex; justify-content:center; align-items:center;
        height:100vh; padding:20px;
        overflow-x:hidden;
    }

    .login-container {
        background:#fff;
        padding:40px 30px;
        border-radius:15px;
        box-shadow:0 8px 25px rgba(0,0,0,0.2);
        width:100%; max-width:450px;
        text-align:center;
        opacity:0;
        transform: translateY(-50px);
        transition: all 0.8s ease-out;
    }

    .login-container.visible {
        opacity:1;
        transform: translateY(0);
    }

    .login-container h2 {
        color:#006400;
        margin-bottom:25px;
        font-size:26px;
    }

    label {
        display:block;
        margin-top:15px;
        margin-bottom:5px;
        font-weight:bold;
        text-align:left;
    }

    select, input[type="password"] {
        width:100%;
        padding:12px 10px;
        border-radius:8px;
        border:1px solid #ccc;
        font-size:16px;
        transition: all 0.3s ease;
    }
    select:focus, input:focus {
        outline:none;
        border-color:#228B22;
        box-shadow:0 0 8px rgba(34,139,34,0.2);
    }

    .btn {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        width:100%;
        background:#006400;
        color:#fff;
        padding:14px 0;
        margin-top:25px;
        border:none;
        border-radius:8px;
        font-size:18px;
        cursor:pointer;
        transition: all 0.3s ease;
    }
    .btn:hover { background:#228B22; transform: translateY(-2px); }

    .error {
        color:red;
        margin-top:15px;
        font-weight:bold;
    }

    .link-home {
        margin-top:20px;
        font-size:14px;
    }
    .link-home a {
        color:#006400;
        text-decoration:none;
        transition: all 0.3s ease;
    }
    .link-home a:hover { color:#228B22; }

    @media (max-width: 600px) {
        .login-container { padding:30px 20px; }
        .login-container h2 { font-size:22px; }
        select, input[type="password"] { font-size:15px; padding:10px; }
        .btn { font-size:16px; padding:12px 0; }
    }
</style>
</head>
<body>

<div class="login-container" id="loginForm">
    <h2><i class="fas fa-user-lock"></i> Connexion à mon groupe</h2>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>

    <form method="POST">
        <label for="groupe">Nom du Groupe :</label>
        <select name="groupe" id="groupe" required>
            <option value="">-- Sélectionnez un groupe --</option>
            <?php foreach ($groupes as $grp => $pass) echo "<option value=\"$grp\">$grp</option>"; ?>
        </select>

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" placeholder="Entrez votre mot de passe" required>

        <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Se connecter</button>
    </form>

    <div class="link-home"><a href="index.php"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a></div>
</div>

<script>
// Animation légère à l'arrivée
window.addEventListener('load', () => {
    document.getElementById('loginForm').classList.add('visible');
});
</script>

</body>
</html>
