<?php
session_start();
if (!isset($_SESSION['groupe']) || $_SESSION['groupe'] !== 'Coordination') {
    header("Location: login.php");
    exit();
}

require_once 'vendor/autoload.php';
require_once 'db.php'; // Connexion PDO

$groupe = $_GET['groupe'] ?? '';
$isGlobal = ($groupe === 'all');

// Préparer la requête
if ($isGlobal) {
    $stmt = $pdo->query("SELECT * FROM membres ORDER BY groupe ASC, type ASC, TRIM(nom_prenoms) ASC");
    $title = "Liste complète des inscriptions";
    $filename = "LISTE_INSCRIPTIONS_COMPLETES.pdf";
} else {
    $stmt = $pdo->prepare("SELECT * FROM membres WHERE groupe=? ORDER BY type ASC, TRIM(nom_prenoms) ASC");
    $stmt->execute([$groupe]);
    $title = "Liste des inscriptions du groupe $groupe";
    $filename = "LISTE_INSCRIPTIONS_" . preg_replace('/\s+/', '_', $groupe) . ".pdf";
}

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$data) die("Aucune inscription trouvée.");

// Colonnes
$columns = ['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Catholicité','CEB','Grade/Titre','Contacts','Groupe'];

// Génération PDF pro
function generatePDF($title,$columns,$data,$filename){
    require_once 'tcpdf_min/tcpdf.php';
    class MyPDF extends TCPDF {
        public $myTitle='';
        public function Header(){
            if($this->getPage()===1){
                $imageFile=__DIR__.'/En.png';
                if(file_exists($imageFile)){
                    $logoWidth=190;
                    $this->Image($imageFile,($this->getPageWidth()-$logoWidth)/2,8,$logoWidth);
                }
                $this->SetY(65);
                $this->SetFont('helvetica','B',14);
                $this->Cell(0,10,$this->myTitle,0,1,'C');
                $this->Ln(5);
            }
        }
        public function Footer(){
            $this->SetY(-15);
            $this->SetFont('helvetica','I',8);
            $this->Cell(0,10,'Enfance Missionnaire Allada - Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages().' - '.date('d/m/Y H:i'),0,0,'C');
        }
    }

    $pdf = new MyPDF('L','mm','A4');
    $pdf->myTitle = $title;
    $pdf->SetCreator('Enfance Missionnaire');
    $pdf->SetAuthor('Enfance Missionnaire');
    $pdf->SetTitle($title);
    $pdf->SetMargins(10,80,10);
    $pdf->AddPage();
    $pdf->SetFont('helvetica','',10);
    $pdf->setPrintHeader(false);
    $pdf->SetMargins(10,20,10);

    $tbl = '<style>
        table { border-collapse: collapse; width: 100%; font-size: 9.5pt; }
        th { background-color: #2F5597; color: #fff; text-align: center; font-weight: bold; border: 1px solid #333; padding: 5px; }
        td { border: 1px solid #999; padding: 4px; vertical-align: middle; }
        .center { text-align: center; }
        .small-col { width: 25px; }
    </style><table border="1" cellpadding="4" cellspacing="0"><tr>';

    foreach($columns as $col){
        $extraClass = ($col=='#')?" class='small-col'":""; 
        $tbl .= "<th$extraClass>$col</th>";
    }
    $tbl .= '</tr>';

    $num=1;
    foreach($data as $row){
        $bgcolor = ($num%2==0)?'#f9f9f9':'#ffffff';
        $tbl .= "<tr style='background-color:$bgcolor;'>";
        foreach($columns as $col){
            if($col=='#') $tbl .= "<td class='center small-col'>$num</td>";
            else {
                $fieldMap = [
                    'Nom et Prénoms'=>'nom_prenoms',
                    'Date de naissance'=>'date_naissance',
                    'Niveau/Profession'=>'niveau_profession',
                    'Catholicité'=>'catholicite',
                    'CEB'=>'ceb',
                    'Grade/Titre'=>'grade_titre',
                    'Contacts'=>'contacts',
                    'Groupe'=>'groupe'
                ];
                $field = $fieldMap[$col] ?? '';
                $val = htmlspecialchars($row[$field] ?? '');
                $tbl .= "<td>".($col=='Date de naissance'||$col=='Contacts'||$col=='Groupe'? "<div class='center'>$val</div>":$val)."</td>";
            }
        }
        $tbl .= '</tr>';
        $num++;
    }
    $tbl .= '</table>';

    $pdf->writeHTML($tbl,true,false,true,false,'');
    $outputPath = __DIR__."/temp/$filename";
    if(!file_exists(__DIR__."/temp")) mkdir(__DIR__."/temp",0777,true);
    $pdf->Output($outputPath,'F');
    return "temp/$filename";
}

$pdfPath = generatePDF($title,$columns,$data,$filename);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($title); ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
body { font-family: Arial,sans-serif; background:#f4f4f9; padding:20px; }
h2 { text-align:center; color:#006400; margin-bottom:20px; }
.pdf-container { text-align:center; }
iframe { width:100%; height:800px; border:1px solid #ccc; border-radius:8px; }
.actions { text-align:center; margin-bottom:20px; }
.btn {
    display:inline-flex; align-items:center; gap:8px;
    padding:12px 24px; font-size:16px; font-weight:600;
    border:none; border-radius:8px; cursor:pointer;
    text-decoration:none; transition:all 0.3s ease;
    background: linear-gradient(135deg, #006400, #228B22);
    color:#fff;
}
.btn:hover { background: linear-gradient(135deg, #228B22, #006400); transform: translateY(-2px);}
.btn i { font-size:18px; }
</style>
</head>
<body>

<h2><?php echo htmlspecialchars($title); ?></h2>

<div class="actions">
    <a href="<?php echo $pdfPath;?>" download class="btn">
        <i class="fas fa-file-download"></i> Télécharger PDF
    </a>
</div>

<div class="pdf-container">
    <iframe src="<?php echo $pdfPath;?>"></iframe>
</div>

</body>
</html>
