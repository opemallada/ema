<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php'; // Connexion PDO centralisée

use PhpOffice\PhpWord\TemplateProcessor;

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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fiche de cotisation - <?=htmlspecialchars($groupe)?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
/* Base et police */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f4f9;
    margin:0; padding:0; color:#333;
    animation: fadeIn 0.8s ease;
}

/* Header */
header {
    background:#006400;
    color:#fff;
    padding:25px 20px;
    text-align:center;
    border-bottom: 4px solid #228B22;
}
header h1 { font-size:28px; margin:0; animation: fadeInDown 0.7s; }

/* Contenu principal */
main {
    max-width:800px;
    margin:auto;
    padding:40px 20px;
    display:grid;
    gap:25px;
}

/* Carte */
.card {
    background:#fff;
    border-radius:14px;
    padding:25px 15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    text-align:center;
    transition: transform 0.3s, box-shadow 0.3s;
    animation: slideUp 0.8s ease;
}
.card:hover { transform: translateY(-6px); box-shadow:0 12px 25px rgba(0,0,0,0.2); }

/* Bouton */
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
    transition: all 0.3s;
    box-shadow:0 4px 12px rgba(0,0,0,0.15);
}
.btn:hover {
    background:linear-gradient(135deg,#228B22,#006400);
    transform: translateY(-3px);
    box-shadow:0 6px 15px rgba(0,0,0,0.25);
}

/* Footer */
footer {
    background:#333;
    color:#fff;
    text-align:center;
    padding:15px 10px;
    font-size:12px;
    margin-top:40px;
}
footer p { margin:5px 0; }

/* Responsive */
@media(max-width:768px){
    main { padding:20px 15px; }
    header h1 { font-size:24px; }
    .btn { font-size:14px; padding:12px 20px; }
}

/* Animations */
@keyframes fadeIn {
    from { opacity:0; }
    to { opacity:1; }
}
@keyframes fadeInDown {
    from { opacity:0; transform:translateY(-20px);}
    to { opacity:1; transform:translateY(0);}
}
@keyframes slideUp {
    from { opacity:0; transform:translateY(20px);}
    to { opacity:1; transform:translateY(0);}
}
</style>
</head>
<body>

<header>
    <h1>Fiche de cotisation annuelle du groupe : <?=htmlspecialchars($groupe)?></h1>
</header>

<main>
    <div class="card">
        <h2><i class="fas fa-file-word"></i> Génération de la fiche</h2>
        <p>Cliquer sur le bouton ci-dessous pour générer et télécharger la fiche de cotisation annuelle de votre groupe.</p>
        <a id="generateBtn" class="btn"><i class="fas fa-download"></i> Télécharger la fiche</a>
    </div>
</main>

<script>
document.getElementById('generateBtn').addEventListener('click', function(){
    const btn = this;
    btn.textContent = "Génération en cours...";
    btn.style.pointerEvents = "none";

    fetch('generate_cotisation_backend.php', { method:'GET' })
        .then(resp => {
            if(!resp.ok) throw new Error('Erreur serveur');
            return resp.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'FICHE DE COTISATION ANNUELLE :<?=htmlspecialchars($groupe)?>.docx';
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
            btn.textContent = "Télécharger la fiche";
            btn.style.pointerEvents = "auto";
        })
        .catch(err=>{
            alert("Erreur lors de la génération : "+err.message);
            btn.textContent = "Télécharger la fiche";
            btn.style.pointerEvents = "auto";
        });
});
</script>

</body>
</html>
