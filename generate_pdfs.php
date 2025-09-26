<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php'; // Fichier de connexion à ta base MySQL



if (!isset($_SESSION['groupe'])) {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];

// ===========================
// FONCTION POUR GENERER PDF
// ===========================
function generatePDF($title, $columns, $data, $filename) {
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 10);
    
    // Titre
    $pdf->Cell(0, 10, $title, 0, 1, 'C');
    $pdf->Ln(5);

    // Tableau HTML
    $tbl = '<table border="1" cellpadding="4">';
    $tbl .= '<tr>';
    foreach ($columns as $col) {
        $tbl .= "<th>{$col}</th>";
    }
    $tbl .= '</tr>';

    $num = 1;
    foreach ($data as $row) {
        $tbl .= '<tr>';
        foreach ($columns as $col) {
            if ($col == '#' || $col == 'Numéro') {
                $tbl .= "<td>{$num}</td>";
            } elseif (isset($row[strtolower(str_replace(' ', '_', $col))])) {
                $tbl .= "<td>{$row[strtolower(str_replace(' ', '_', $col))]}</td>";
            } else {
                $tbl .= "<td>&nbsp;</td>";
            }
        }
        $tbl .= '</tr>';
        $num++;
    }

    $tbl .= '</table>';
    $pdf->writeHTML($tbl, true, false, false, false, '');
    $pdf->Output($filename, 'D');
}

// ===========================
// 1️⃣ PDF par groupe
// ===========================

// Animateurs
$stmt = $pdo->prepare("SELECT * FROM membres WHERE groupe=? AND type='animateur' ORDER BY nom_prenoms");
$stmt->execute([$groupe]);
$animateurs = $stmt->fetchAll();
if($animateurs){
    $columns = ['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Degré de catholicité','CEB','Grade/Titre','Contacts'];
    generatePDF("Liste des animateurs - Groupe $groupe", $columns, $animateurs, "{$groupe}_animateurs.pdf");
}

// Enfants
$stmt = $pdo->prepare("SELECT * FROM membres WHERE groupe=? AND type='enfant' ORDER BY nom_prenoms");
$stmt->execute([$groupe]);
$enfants = $stmt->fetchAll();
if($enfants){
    $columns = ['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Degré de catholicité','CEB','Grade/Titre','Contacts'];
    generatePDF("Liste des enfants - Groupe $groupe", $columns, $enfants, "{$groupe}_enfants.pdf");
}

// ===========================
// 2️⃣ PDF complet (tous les groupes)
// ===========================

// Animateurs complets
$stmt = $pdo->query("SELECT * FROM membres WHERE type='animateur' ORDER BY groupe, nom_prenoms");
$allAnimateurs = $stmt->fetchAll();
if($allAnimateurs){
    $columns = ['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Degré de catholicité','CEB','Grade/Titre','Contacts','Groupe'];
    generatePDF("Liste complète des animateurs", $columns, $allAnimateurs, "Tous_animateurs.pdf");
}

// Enfants complets
$stmt = $pdo->query("SELECT * FROM membres WHERE type='enfant' ORDER BY groupe, nom_prenoms");
$allEnfants = $stmt->fetchAll();
if($allEnfants){
    $columns = ['#','Nom et Prénoms','Date de naissance','Niveau/Profession','Degré de catholicité','CEB','Grade/Titre','Contacts','Groupe'];
    generatePDF("Liste complète des enfants", $columns, $allEnfants, "Tous_enfants.pdf");
}

// ===========================
// 3️⃣ Fiche de cotisation annuelle par groupe (enfants seulement)
// ===========================
$months = ['Nov','Déc','Jan','Fév','Mar','Avr','Mai','Juin'];

if($enfants){
    $columns = ['Numéro','Nom et Prénoms'];
    foreach($months as $month){
        for($i=1;$i<=4;$i++){
            $columns[] = "$month $i";
        }
    }
    generatePDF("Fiche de cotisation annuelle - Groupe $groupe", $columns, $enfants, "Cotisation_{$groupe}.pdf");
}
?>
