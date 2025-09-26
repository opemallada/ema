<?php
session_start();
require_once 'db.php';

// Vérifier si le groupe est connecté
if (!isset($_SESSION['groupe'])) {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];

// Fonction de journalisation
function logAction($pdo, $groupe, $action, $details = '') {
    $stmt = $pdo->prepare("INSERT INTO historique (groupe, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$groupe, $action, $details]);
}

// Journaliser l'accès au dashboard
if (isset($pdo)) logAction($pdo, $groupe, 'Visite page', 'dashboard.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tableau de bord - <?=htmlspecialchars($groupe)?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
/* === BASE & POLICE UNIFORME === */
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

/* === CONTENEUR PRINCIPAL === */
main {
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap:25px;
}

/* === CARTES === */
.btn-card {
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
.btn-card:hover {
    transform: translateY(-6px);
    box-shadow:0 12px 25px rgba(0,0,0,0.2);
}

/* === BOUTONS === */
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

/* === TITRES === */
h2 {
    color:#006400;
    text-align:center;
    margin-bottom:10px;
    font-weight:600;
}
p { margin-bottom:20px; font-size:16px; text-align:center; }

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
    p { font-size:14px; }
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

<script>
// Logger les actions via fetch
document.addEventListener('DOMContentLoaded', function(){
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(btn=>{
        btn.addEventListener('click', function(){
            const actionName = this.textContent.trim();
            fetch('log_action.php',{
                method:'POST',
                headers:{'Content-Type':'application/json'},
                body:JSON.stringify({action:actionName,page:'dashboard.php',details:''})
            });
        });
    });
});
</script>
</head>
<body>

<header>
    <h1>Espace du groupe <?=htmlspecialchars($groupe)?></h1>
</header>

<main>
    <div class="btn-card">
        <h2>Inscrire un membre</h2>
        <a href="ajouter_membre.php" class="btn"><i class="fas fa-user-plus"></i> Inscrire un membre</a>
    </div>

    <div class="btn-card">
        <h2>Importer un fichier</h2>
        <a href="import_word.php" class="btn"><i class="fas fa-file-word"></i> Importer un fichier Word</a>
    </div>

    <div class="btn-card">
        <h2>Télécharger un PDF</h2>
        <a href="choisir_liste_pdf.php" class="btn"><i class="fas fa-file-pdf"></i> Télécharger les listes PDF</a>
    </div>

    <div class="btn-card">
        <h2>Fiche de cotisation</h2>
        <a href="generate_cotisation.php" class="btn"><i class="fas fa-coins"></i> Fiche de cotisation annuelle</a>
    </div>

    <div class="btn-card">
        <h2>Déconnexion</h2>
        <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> OPEM - Allada</p>
    <p>Contacts : +229 01 90 82 75 32 / +229 01 98 64 22 89 | Email : opemallada@gmail.com</p>
</footer>

</body>
</html>
