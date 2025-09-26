<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php';

if (!isset($_SESSION['groupe']) || $_SESSION['groupe'] !== 'Coordination') {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];

// === LOG ===
function logAction($pdo, $groupe, $action, $details='') {
    $stmt = $pdo->prepare("INSERT INTO historique (groupe, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$groupe, $action, $details]);
}

// === CLASSE PDF ===
class MyPDF extends TCPDF {
    public $myTitle = '';
    public function Header() {
        if ($this->getPage()===1){
            $imageFile = __DIR__.'/En.png';
            if(file_exists($imageFile)) $this->Image($imageFile,($this->getPageWidth()-190)/2,8,190);
            $this->SetY(65);
            $this->SetFont('helvetica','B',14);
            $this->Cell(0,10,$this->myTitle,0,1,'C');
            $this->Ln(5);
        }
    }
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica','I',8);
        $this->Cell(0,10,'Enfance Missionnaire Allada - Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages().' - '.date('d/m/Y H:i'),0,0,'C');
    }
}

// === FONCTION DE GÉNÉRATION PDF ===
function generateProfessionalPDF($title,$columns,$data,$filename){
    global $groupe,$pdo;
    $pdf=new MyPDF('L','mm','A4');
    $pdf->myTitle=$title;
    $pdf->SetCreator('Enfance Missionnaire');
    $pdf->SetAuthor('Enfance Missionnaire');
    $pdf->SetTitle($title);
    $pdf->SetMargins(10,80,10);
    $pdf->AddPage();
    $pdf->SetFont('helvetica','',10);

    $tbl='<style>table{border-collapse:collapse;width:100%;font-size:9.5pt;} th{background-color:#2F5597;color:#fff;text-align:center;font-weight:bold;border:1px solid #333;padding:5px;} td{border:1px solid #999;padding:4px;vertical-align:middle;} .center{text-align:center;} .small-col{width:25px;}</style><table border="1" cellpadding="4" cellspacing="0"><tr>';
    foreach($columns as $col){ $extraClass=($col==='#')?" class='small-col'":""; $tbl.="<th{$extraClass}>{$col}</th>"; }
    $tbl.='</tr>';

    $num=1;
    foreach($data as $row){
        $bgcolor=($num%2==0)?'#f9f9f9':'#ffffff';
        $tbl.="<tr style='background-color:{$bgcolor};'>";
        foreach($columns as $col){
            if($col==='#') $tbl.="<td class='center small-col'>{$num}</td>";
            else {
                $fieldMap=['Nom et Prénoms'=>'nom_prenoms','Date de naissance'=>'date_naissance','Niveau/Profession'=>'niveau_profession','Catholicité'=>'catholicite','CEB'=>'ceb','Grade/Titre'=>'grade_titre','Contacts'=>'contacts','Groupe'=>'groupe'];
                $field=$fieldMap[$col]??'';
                $val=htmlspecialchars($row[$field]??'');
                $tbl.=in_array($col,['Date de naissance','Contacts','Groupe'])?"<td class='center'>{$val}</td>":"<td>{$val}</td>";
            }
        }
        $tbl.='</tr>';
        $num++;
    }
    $tbl.='</table>';
    $pdf->writeHTML($tbl,true,false,true,false,'');

    $outputDir=__DIR__.'/temp';
    if(!file_exists($outputDir)) mkdir($outputDir,0777,true);
    $outputPath="$outputDir/$filename";
    $pdf->Output($outputPath,'F');

    logAction($pdo,$groupe,"Téléchargement PDF","Type : $filename");
    return "temp/$filename";
}

// === GÉNÉRATION PDF SUR DEMANDE ===
$pdfToDisplay = '';
if(isset($_GET['type'])){
    $type = $_GET['type'];
    $allowed = ['animateurs_groupe','enfants_groupe','animateurs_complet','enfants_complet'];
    if(!in_array($type,$allowed)) die("Type de liste invalide.");

    // Récupération des données
    $data=[]; $title=''; $filename='';
    switch($type){
        case 'animateurs_groupe':
            $stmt=$pdo->prepare("SELECT * FROM membres WHERE groupe=? AND type='animateur' ORDER BY TRIM(nom_prenoms) ASC");
            $stmt->execute([$groupe]); $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
            $title="LISTE DES ANIMATEURS DU GROUPE $groupe"; $filename="{$groupe}_animateurs.pdf"; break;
        case 'enfants_groupe':
            $stmt=$pdo->prepare("SELECT * FROM membres WHERE groupe=? AND type='enfant' ORDER BY TRIM(nom_prenoms) ASC");
            $stmt->execute([$groupe]); $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
            $title="LISTE DES ENFANTS DU GROUPE $groupe"; $filename="{$groupe}_enfants.pdf"; break;
        case 'animateurs_complet':
            $stmt=$pdo->query("SELECT * FROM membres WHERE type='animateur' ORDER BY groupe ASC, TRIM(nom_prenoms) ASC");
            $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
            $title="LISTE DES ANIMATEURS MISSIONNAIRES"; $filename="LISTE DES ANIMATEURS MISSIONNAIRES.pdf"; break;
        case 'enfants_complet':
            $stmt=$pdo->query("SELECT * FROM membres WHERE type='enfant' ORDER BY groupe ASC, TRIM(nom_prenoms) ASC");
            $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
            $title="LISTE DES ENFANTS MISSIONNAIRES"; $filename="LISTE DES ENFANTS MISSIONNAIRES.pdf"; break;
    }

    if(!empty($data)){
        $columns=['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Catholicité','CEB','Grade/Titre'];
        if(in_array($type,['animateurs_complet','enfants_complet'])) $columns[]='Groupe';
        $pdfToDisplay = generateProfessionalPDF($title,$columns,$data,$filename);
    }
}

// === DONNÉES POUR LE DASHBOARD ===
$statsStmt = $pdo->query("SELECT groupe, COUNT(*) as total, SUM(type='enfant') as enfants, SUM(type='animateur') as animateurs FROM membres GROUP BY groupe");
$stats = $statsStmt->fetchAll(PDO::FETCH_ASSOC);

$filterGroupe = $_GET['filter_groupe'] ?? '';
$historySQL = "SELECT * FROM historique".($filterGroupe?" WHERE groupe = :groupe":"")." ORDER BY timestamp DESC";
$historyStmt = $pdo->prepare($historySQL);
$historyStmt->execute($filterGroupe?[':groupe'=>$filterGroupe]:[]);
$history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

$groupsStmt = $pdo->query("SELECT DISTINCT groupe FROM membres ORDER BY groupe ASC");
$allGroups = $groupsStmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Espace Coordination - EMA</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
body { font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin:0; padding:0; background:#f4f4f9; }
h1,h2 { color:#006400; text-align:center; }
.container { max-width:1200px; margin:auto; padding:20px; display:grid; gap:30px; }
.card { background:#fff; border-radius:12px; padding:25px; box-shadow:0 4px 20px rgba(0,0,0,0.1); transition: transform 0.4s, box-shadow 0.4s; }
.card:hover { transform: translateY(-10px) rotateX(2deg); box-shadow:0 15px 35px rgba(0,0,0,0.2); }
.button-group { display:flex; flex-wrap:wrap; gap:12px; margin-bottom:15px; justify-content:center; }
.btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 22px; font-size:15px; font-weight:600; background:#006400; color:#fff; border-radius:8px; text-decoration:none; transition: all 0.3s; }
.btn:hover { background:#228B22; transform: translateY(-3px); box-shadow:0 4px 15px rgba(0,0,0,0.15); }
table { width:100%; border-collapse: collapse; margin-top:15px; table-layout: auto; }
th, td { border:1px solid #999; padding:10px; text-align:center; font-size:14px; word-wrap: break-word; overflow-wrap: anywhere; }
th { background:#006400; color:#fff; }
.filter { display:flex; justify-content:flex-end; flex-wrap:wrap; gap:12px; margin-bottom:15px; }
select { padding:6px 12px; border-radius:6px; border:1px solid #ccc; }
.pdf-container { margin-top:20px; text-align:center; }
iframe { width:100%; height:800px; border:1px solid #ccc; border-radius:8px; }
@media(max-width:768px){ .container { grid-template-columns: 1fr; padding:10px; } table { font-size:12px; } th, td { padding:6px; } }
</style>
</head>
<body>
<h1><i class="fas fa-users-cog"></i> Espace Coordination</h1>
<div class="container">

    <!-- Générer listes -->
    <div class="card">
        <h2>Générer les listes générales</h2>
        <div class="button-group">
            <a class="btn" href="?type=enfants_complet"><i class="fas fa-file-pdf"></i> Liste générale des Enfants</a>
            <a class="btn" href="?type=animateurs_complet"><i class="fas fa-file-pdf"></i> Liste générale des Animateurs</a>
            <a class="btn" href="index.php"><i class="fas fa-home"></i> Retour à l'accueil</a>
        </div>
    </div>

    <?php if($pdfToDisplay!==''): ?>
    <!-- Affichage PDF -->
    <div class="card">
        <h2>Prévisualisation du PDF</h2>
        <div class="pdf-container">
            <iframe id="pdf-frame" src="<?=$pdfToDisplay;?>"></iframe>
        </div>
        <div class="button-group">
            <a href="<?=$pdfToDisplay;?>" download class="btn"><i class="fas fa-download"></i> Télécharger le PDF</a>
        </div>
    </div>
    <script>
        const iframe = document.getElementById('pdf-frame');
        iframe.src = iframe.src;
        iframe.scrollIntoView({ behavior: 'smooth', block: 'start' });
    </script>
    <?php endif; ?>

    <!-- Statistiques -->
    <div class="card">
        <h2>Statistiques par groupe</h2>
        <table>
            <tr><th>Groupe</th><th>Total inscrits</th><th>Enfants</th><th>Animateurs</th></tr>
            <?php foreach($stats as $s): ?>
            <tr>
                <td><?=htmlspecialchars($s['groupe']);?></td>
                <td><?=$s['total'];?></td>
                <td><?=$s['enfants'];?></td>
                <td><?=$s['animateurs'];?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Historique -->
    <div class="card">
        <h2>Historique des actions</h2>
        <div class="filter">
            <form method="get">
                <label>Filtrer par groupe: </label>
                <select name="filter_groupe" onchange="this.form.submit()">
                    <option value="">Tous les groupes</option>
                    <?php foreach($allGroups as $grp): ?>
                        <option value="<?=htmlspecialchars($grp);?>" <?=($grp==$filterGroupe)?'selected':'';?>><?=htmlspecialchars($grp);?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn">Filtrer</button></noscript>
            </form>
        </div>
        <table>
            <tr><th>#</th><th>Groupe</th><th>Action</th><th>Détails</th><th>Horodatage</th></tr>
            <?php $i=1; foreach($history as $h): ?>
            <tr>
                <td><?=$i++;?></td>
                <td><?=htmlspecialchars($h['groupe']);?></td>
                <td><?=htmlspecialchars($h['action']);?></td>
                <td><?=htmlspecialchars($h['details']);?></td>
                <td><?=htmlspecialchars($h['timestamp']);?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>
</body>
</html>
