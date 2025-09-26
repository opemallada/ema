<?php
session_start();

if (!isset($_SESSION['groupe'])) {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];
require_once 'vendor/autoload.php';
require_once 'db.php';

if (ob_get_length()) ob_end_clean();

// === LOG AUTOMATIQUE ===
function logAction($pdo, $groupe, $action, $details='') {
    $stmt = $pdo->prepare("INSERT INTO historique (groupe, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$groupe, $action, $details]);
}

// === CLASSE PDF ===
class MyPDF extends TCPDF {
    public $myTitle = '';

    public function Header() {
        if ($this->getPage() === 1) {
            $imageFile = __DIR__.'/En.png';
            if(file_exists($imageFile)){
                $logoWidth = 190;
                $this->Image($imageFile, ($this->getPageWidth()-$logoWidth)/2, 8, $logoWidth);
            }
            $this->SetY(65);
            $this->SetFont('helvetica','B',14);
            $this->Cell(0,10,$this->myTitle,0,1,'C');
            $this->Ln(5);
            $this->setTopMargin(80);
        } else {
            $this->setTopMargin(20);
            $this->SetY(15);
        }
    }

    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica','I',8);
        $this->Cell(
            0,
            10,
            'Enfance Missionnaire Allada - Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages().' - '.date('d/m/Y'),
            0,0,'C'
        );
    }
}

// === FONCTION DE GÉNÉRATION ===
function generateProfessionalPDF($title,$columns,$data,$filename){
    global $groupe,$pdo;
    $pdf = new MyPDF('L','mm','A4');
    $pdf->myTitle = $title;
    $pdf->SetCreator('Enfance Missionnaire');
    $pdf->SetAuthor('Enfance Missionnaire');
    $pdf->SetTitle($title);

    $pdf->SetMargins(10,80,10);
    $pdf->AddPage();
    $pdf->SetMargins(10,20,10);
    $pdf->SetFont('helvetica','',10);

    // Tableau HTML avec largeur en pourcentage
    $tbl='<style>
        table{border-collapse:collapse;width:100%;font-size:9.5pt;}
        th{background-color:#2F5597;color:#fff;text-align:center;font-weight:bold;border:1px solid #333;padding:5px;}
        td{border:1px solid #999;padding:4px;vertical-align:middle;}
    </style><table border="1" cellpadding="4" cellspacing="0"><tr>';

    $numColWidth = 5; // 5% pour la colonne #
    $otherColCount = count($columns) - 1;
    $otherColWidth = 95 / $otherColCount; // répartit le reste

    foreach($columns as $col){
        if($col==='#'){
            $tbl.="<th style='width:{$numColWidth}%;text-align:center;'>{$col}</th>";
        } else {
            $tbl.="<th style='width:{$otherColWidth}%;'>{$col}</th>";
        }
    }
    $tbl.='</tr>';

    $num=1;
    foreach($data as $row){
        $bgcolor=($num%2==0)?'#f9f9f9':'#ffffff';
        $tbl.="<tr style='background-color:{$bgcolor};'>";
        foreach($columns as $col){
            if($col==='#') {
                $tbl.="<td style='width:{$numColWidth}%;text-align:center;'>{$num}</td>";
            } else {
                $fieldMap=[
                    'Nom et Prénoms'=>'nom_prenoms',
                    'Date de naissance'=>'date_naissance',
                    'Niveau/Profession'=>'niveau_profession',
                    'Catholicité'=>'catholicite',
                    'CEB'=>'ceb',
                    'Grade/Titre'=>'grade_titre',
                    'Contacts'=>'contacts',
                    'Groupe'=>'groupe'
                ];
                $field=$fieldMap[$col]??'';
                $val=htmlspecialchars($row[$field]??'');
                $tbl.=in_array($col,['Date de naissance','Contacts','Groupe'])
                    ? "<td style='width:{$otherColWidth}%;text-align:center;'>{$val}</td>"
                    : "<td style='width:{$otherColWidth}%;'>{$val}</td>";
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

// === RÉCUPÉRATION DONNÉES ===
$type = $_GET['type'] ?? '';
$data = [];
$title = '';
$filename = '';

switch($type){
    case 'animateurs_groupe':
        $stmt=$pdo->prepare("SELECT * FROM membres WHERE groupe=? AND type='animateur' ORDER BY TRIM(nom_prenoms) ASC");
        $stmt->execute([$groupe]); $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $title="LISTE DES ANIMATEURS DU GROUPE $groupe"; $filename="LISTE_DES_ANIMATEURS_DU_GROUPE_{$groupe}.pdf"; break;
    case 'enfants_groupe':
        $stmt=$pdo->prepare("SELECT * FROM membres WHERE groupe=? AND type='enfant' ORDER BY TRIM(nom_prenoms) ASC");
        $stmt->execute([$groupe]); $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $title="LISTE DES ENFANTS DU GROUPE $groupe"; $filename="LISTE_DES_ENFANTS_DU_GROUPE_{$groupe}.pdf"; break;
    case 'animateurs_complet':
        $stmt=$pdo->query("SELECT * FROM membres WHERE type='animateur' ORDER BY groupe ASC, TRIM(nom_prenoms) ASC");
        $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $title="LISTE DES ANIMATEURS MISSIONNAIRES"; $filename="LISTE_DES_ANIMATEURS_MISSIONNAIRES.pdf"; break;
    case 'enfants_complet':
        $stmt=$pdo->query("SELECT * FROM membres WHERE type='enfant' ORDER BY groupe ASC, TRIM(nom_prenoms) ASC");
        $data=$stmt->fetchAll(PDO::FETCH_ASSOC);
        $title="LISTE DES ENFANTS MISSIONNAIRES"; $filename="LISTE_DES_ENFANTS_MISSIONNAIRES.pdf"; break;
    default: die("Type de liste invalide.");
}

if(empty($data)) die("Aucun membre trouvé pour ce critère.");

$columns=['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Catholicité','CEB','Grade/Titre'];
if(in_array($type,['animateurs_complet','enfants_complet'])) $columns[]='Groupe';

$pdfPath=generateProfessionalPDF($title,$columns,$data,$filename);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($title); ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
body { font-family: Arial,sans-serif; background:#f4f4f9; padding:20px; }
h2 { text-align:center; color:#006400; }
.pdf-container { margin-top:20px; text-align:center; }
iframe { width:100%; height:800px; border:1px solid #ccc; border-radius:8px; }
.actions { margin:20px 0; text-align:center; }
.btn { display:inline-flex; align-items:center; gap:8px; padding:12px 24px; font-size:16px; font-weight:600; border:none; border-radius:8px; cursor:pointer; text-decoration:none; transition: all 0.3s ease; }
.btn-download { background:linear-gradient(135deg,#006400,#228B22); color:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.15); }
.btn-download:hover { background:linear-gradient(135deg,#228B22,#006400); transform:translateY(-2px); box-shadow:0 6px 14px rgba(0,0,0,0.2); }
.btn-download i { font-size:18px; }
</style>
</head>
<body>
<h2><?php echo htmlspecialchars($title); ?></h2>
<div class="actions">
    <a href="<?php echo $pdfPath; ?>" download class="btn btn-download">
        <i class="fas fa-file-download"></i> Télécharger le fichier
    </a>
</div>
<div class="pdf-container">
    <iframe src="<?php echo $pdfPath; ?>"></iframe>
</div>
</body>
</html>
