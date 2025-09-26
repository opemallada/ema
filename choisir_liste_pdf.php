<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['groupe'])) {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];

function logAction($pdo, $groupe, $action, $details = '') {
    $stmt = $pdo->prepare("INSERT INTO historique (groupe, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$groupe, $action, $details]);
}

if (isset($_GET['type'])) {
    $type = $_GET['type'];
    logAction($pdo, $groupe, "Téléchargement PDF", "Type : $type");
    header("Location: generate_listes_pdf.php?type=$type");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Choisir la liste PDF - <?=htmlspecialchars($groupe)?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
/* === STYLE GLOBAL AVEC POLICE UNIFORME === */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f4f9;
    margin:0; padding:0;
    color:#333;
    animation: fadeIn 1s ease;
}

/* === HEADER === */
header {
    background:#006400;
    color:#fff;
    padding:25px 20px;
    text-align:center;
    border-bottom: 4px solid #228B22;
    animation: slideDown 0.8s ease;
}
header h1 { font-size:28px; margin:0; font-weight:700; }
header p { font-size:16px; margin-top:5px; }

/* === CONTENU PRINCIPAL === */
main {
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap:25px;
}

/* === CARDS === */
.card {
    background:#fff;
    border-radius:14px;
    padding:25px 15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: fadeUp 0.8s ease;
}
.card:hover {
    transform: translateY(-6px);
    box-shadow:0 12px 25px rgba(0,0,0,0.2);
}

/* === TITRES & BOUTONS === */
h2 {
    color:#006400;
    text-align:center;
    margin-bottom:10px;
    font-weight:600;
}
.btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:15px 25px;
    background:linear-gradient(135deg,#006400,#228B22);
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    transition: all 0.3s ease;
    width:100%;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
.btn:hover {
    background:linear-gradient(135deg,#228B22,#006400);
    transform: translateY(-3px);
    box-shadow:0 6px 14px rgba(0,0,0,0.25);
}
.btn i { font-size:18px; }

/* === FOOTER === */
footer {
    background:#333;
    color:#fff;
    text-align:center;
    padding:15px 10px;
    font-size:13px;
    margin-top:40px;
    line-height:1.6;
    animation: fadeIn 1s ease;
}
footer p { margin:5px 0; }

/* === RESPONSIVE === */
@media(max-width:768px){
    main { grid-template-columns:1fr; padding:20px 15px; }
    header h1 { font-size:24px; }
    .btn { font-size:14px; padding:12px 20px; }
    h2 { font-size:20px; }
}

/* === ANIMATIONS === */
@keyframes fadeIn {
    from { opacity:0; }
    to { opacity:1; }
}
@keyframes fadeUp {
    from { opacity:0; transform:translateY(20px);}
    to { opacity:1; transform:translateY(0);}
}
@keyframes slideDown {
    from { opacity:0; transform:translateY(-20px);}
    to { opacity:1; transform:translateY(0);}
}
</style>
</head>
<body>

<header>
    <h1>Choisir la liste PDF à télécharger</h1>
    <p>Groupe : <strong><?=htmlspecialchars($groupe)?></strong></p>
</header>

<main>
    <div class="card">
        <h2>Liste des animateurs du groupe</h2>
        <a href="?type=animateurs_groupe" class="btn"><i class="fas fa-users"></i> Télécharger</a>
    </div>

    <div class="card">
        <h2>Liste des enfants du groupe</h2>
        <a href="?type=enfants_groupe" class="btn"><i class="fas fa-child"></i> Télécharger</a>
    </div>

    <div class="card">
        <h2>Liste de tous les animateurs missionnaires</h2>
        <a href="?type=animateurs_complet" class="btn"><i class="fas fa-users"></i> Télécharger</a>
    </div>

    <div class="card">
        <h2>Liste de tous les enfants missionnaires</h2>
        <a href="?type=enfants_complet" class="btn"><i class="fas fa-child"></i> Télécharger</a>
    </div>

    <div class="card">
        <h2>Retour</h2>
        <a href="dashboard.php" class="btn"><i class="fas fa-arrow-left"></i> Tableau de bord</a>
    </div>
</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> OPEM - Allada</p>
    <p>Contacts : +229 01 90 82 75 32 / +229 01 98 64 22 89 | Email : opemallada@gmail.com</p>
</footer>

</body>
</html>
