<?php
require_once 'db.php';
session_start();

// Mot de passe de coordination
define('COORDINATION_PASSWORD', 'Coord2025'); // à changer

$message = '';

// Gestion de l'ajout
if (isset($_POST['upload_file']) && isset($_FILES['file'])) {
    if ($_POST['coord_password'] === COORDINATION_PASSWORD) {
        if ($_FILES['file']['error'] === 0) {
            $targetDir = 'docs/';
            $filename = basename($_FILES['file']['name']);
            $targetFile = $targetDir . $filename;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
                $stmt = $pdo->prepare("INSERT INTO documents (titre, chemin, date_ajout) VALUES (?, ?, NOW())");
                $stmt->execute([$filename, $targetFile]);
                $message = "Fichier ajouté avec succès !";
            } else {
                $message = "Erreur lors de l'upload du fichier.";
            }
        } else {
            $message = "Veuillez sélectionner un fichier.";
        }
    } else {
        $message = "Mot de passe incorrect !";
    }
}

// Gestion de suppression
if (isset($_POST['delete_file'])) {
    $docId = intval($_POST['doc_id']);
    if ($_POST['coord_password'] === COORDINATION_PASSWORD) {
        $stmt = $pdo->prepare("SELECT chemin FROM documents WHERE id=?");
        $stmt->execute([$docId]);
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($doc) {
            if (file_exists($doc['chemin'])) unlink($doc['chemin']);
            $stmt = $pdo->prepare("DELETE FROM documents WHERE id=?");
            $stmt->execute([$docId]);
            $message = "Fichier supprimé avec succès !";
        }
    } else {
        $message = "Mot de passe incorrect !";
    }
}

// Récupération documents
$stmt = $pdo->query("SELECT * FROM documents ORDER BY date_ajout DESC");
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction pour choisir l'icône selon l'extension
function getFileIcon($filename){
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    switch($ext){
        case 'pdf': return 'fa-file-pdf'; 
        case 'doc':
        case 'docx': return 'fa-file-word';
        case 'zip': return 'fa-file-archive';
        default: return 'fa-file';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fichiers à télécharger EMA </title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
/* === Police et base === */
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f4f9; margin:0; }
header { background: #006400; color: #fff; padding: 25px; text-align: center; border-bottom:5px solid #2F5597; }
header h1 { margin:0; font-size:28px; font-weight:bold; transition:0.3s; }
header h1:hover { transform: scale(1.05); }

main { max-width:1100px; margin:auto; padding: 30px 20px; }

/* === Titres === */
h2 { text-align: center; color: #006400; margin-bottom: 25px; }

/* === Messages === */
.message { color:#155724; background:#d4edda; padding:12px 15px; border-radius:6px; font-weight:500; text-align:center; margin-bottom:20px; transition:0.3s; }
.error { color:#721c24; background:#f8d7da; padding:12px 15px; border-radius:6px; font-weight:500; text-align:center; margin-bottom:20px; transition:0.3s; }

/* === Formulaire upload === */
.upload-form { text-align:center; margin-bottom:30px; }
.upload-form input[type="file"] { padding:8px; border-radius:6px; border:1px solid #ccc; transition:0.3s; }
.upload-form input[type="file"]:hover { border-color:#228B22; }
.add-btn { background:#006400; color:#fff; padding:12px 20px; border:none; border-radius:6px; cursor:pointer; font-size:16px; transition:0.3s; display:inline-flex; align-items:center; gap:8px; }
.add-btn:hover { background:#228B22; transform: translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,0.2); }

/* === Barre recherche === */
#searchInput { width:100%; max-width:400px; padding:10px 12px; margin: 0 auto 20px auto; display:block; border-radius:6px; border:1px solid #ccc; transition:0.3s; }
#searchInput:focus { border-color:#006400; outline:none; box-shadow:0 0 8px rgba(0,100,0,0.3); }

/* === Tableaux === */
.table-responsive { overflow-x:auto; }
table { width:100%; border-collapse: collapse; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 3px 15px rgba(0,0,0,0.1); transition:0.3s; }
table tr:hover { background:#f1fdf1; transform: translateX(1px); }
th, td { padding:12px 15px; text-align:left; border-bottom:1px solid #eee; }
th { background:#2F5597; color:#fff; font-weight:600; text-align:center; }
td.actions { text-align:center; }

/* === Boutons actions === */
a.download-btn, button.delete-btn { font-size:14px; padding:7px 12px; border:none; border-radius:6px; text-decoration:none; cursor:pointer; margin:2px; transition:0.3s; display:inline-flex; align-items:center; gap:5px; }
a.download-btn { background:#006400; color:#fff; }
a.download-btn:hover { background:#228B22; transform: translateY(-2px); box-shadow:0 3px 10px rgba(0,0,0,0.2); }
button.delete-btn { background:#B22222; color:#fff; }
button.delete-btn:hover { background:#FF0000; transform: translateY(-2px); box-shadow:0 3px 10px rgba(0,0,0,0.2); }

/* === Bouton retour === */
.back-btn { display:block; margin:30px auto 0 auto; background:#333; color:#fff; padding:12px 20px; border-radius:8px; text-decoration:none; text-align:center; width:fit-content; transition:0.3s; }
.back-btn:hover { background:#555; transform: translateY(-2px); box-shadow:0 3px 12px rgba(0,0,0,0.3); }

/* === Responsive === */
@media(max-width:768px){
    th, td { font-size:12px; padding:8px 10px; }
    a.download-btn, button.delete-btn { font-size:12px; padding:5px 8px; }
    #searchInput { width:90%; }
}
</style>

<script>
function promptPassword(formId, isDelete=false){
    let pwd = prompt("Entrez le mot de passe de coordination :");
    if(!pwd) return;
    if(isDelete){
        let confirmDel = confirm("Voulez-vous vraiment supprimer ce fichier ?");
        if(!confirmDel) return;
    }
    document.getElementById(formId + "_pwd").value = pwd;
    document.getElementById(formId).submit();
}

function searchTable(){
    let input = document.getElementById("searchInput");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("docsTable");
    let tr = table.getElementsByTagName("tr");
    for(let i=1; i<tr.length; i++){
        let td = tr[i].getElementsByTagName("td")[1];
        if(td){
            let txtValue = td.textContent || td.innerText;
            tr[i].style.display = txtValue.toUpperCase().indexOf(filter) > -1 ? "" : "none";
        }
    }
}
</script>
</head>
<body>

<header>
<h1>Fichiers à télécharger - Enfance Missionnaire</h1>
</header>

<main>
<h2>Fichiers disponibles</h2>
<?php if($message) echo "<p class='message'>$message</p>"; ?>

<div class="upload-form">
    <form id="uploadForm" method="POST" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <input type="hidden" id="uploadForm_pwd" name="coord_password">
        <input type="hidden" name="upload_file" value="1">
        <button type="button" class="add-btn" onclick="promptPassword('uploadForm')">
            <i class="fas fa-upload"></i> Ajouter un fichier
        </button>
    </form>
</div>

<input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Rechercher un fichier...">

<div class="table-responsive">
<table id="docsTable">
    <thead>
        <tr>
            <th>#</th>
            <th>Nom du fichier</th>
            <th>Date d'ajout</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php $i=1; foreach($docs as $doc): ?>
        <tr>
            <td style="text-align:center;"><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($doc['titre']); ?></td>
            <td style="text-align:center;"><?php echo date('d/m/Y H:i', strtotime($doc['date_ajout'])); ?></td>
            <td class="actions">
                <a href="<?php echo htmlspecialchars($doc['chemin']); ?>" download class="download-btn">
                    <i class="fas <?php echo getFileIcon($doc['titre']); ?>"></i> Télécharger
                </a>
                <form id="deleteForm<?php echo $doc['id']; ?>" method="POST" style="display:inline;">
                    <input type="hidden" name="doc_id" value="<?php echo $doc['id']; ?>">
                    <input type="hidden" name="coord_password" id="deleteForm<?php echo $doc['id']; ?>_pwd">
                    <input type="hidden" name="delete_file" value="1">
                    <button type="button" class="delete-btn" onclick="promptPassword('deleteForm<?php echo $doc['id']; ?>', true)">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
</main>

</body>
</html>
