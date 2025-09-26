<?php 
session_start();
require_once 'vendor/autoload.php';
require_once 'db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Vérifier si le groupe est connecté
if (!isset($_SESSION['groupe'])) {
    http_response_code(403);
    echo "Accès refusé";
    exit();
}

$groupe = $_SESSION['groupe'];

// Fonction de journalisation
function logAction($pdo, $groupe, $action, $details = '') {
    $stmt = $pdo->prepare("INSERT INTO historique (groupe, action, details) VALUES (?, ?, ?)");
    $stmt->execute([$groupe, $action, $details]);
}

try {
    // Récupérer les enfants du groupe
    $stmt = $pdo->prepare("SELECT nom_prenoms FROM membres WHERE groupe=? AND type='enfant' ORDER BY nom_prenoms");
    $stmt->execute([$groupe]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$data) {
        logAction($pdo, $groupe, "Export cotisation", "Aucun enfant trouvé");
        http_response_code(404);
        die("Aucun enfant trouvé pour le groupe $groupe.");
    }

    // Charger modèle Word
    $templatePath = __DIR__ . "/FICHE DE COTISATION ANNUELLE.docx";
    if (!file_exists($templatePath)) {
        logAction($pdo, $groupe, "Export cotisation", "Modèle Word introuvable");
        http_response_code(500);
        die("Modèle Word introuvable !");
    }

    $template = new TemplateProcessor($templatePath);
    $template->setValue('GROUPE', $groupe);

    // Cloner les lignes pour les enfants
    $template->cloneRow('NOM', count($data));
    foreach ($data as $i => $row) {
        $index = $i + 1;
        $template->setValue("NUM#{$index}", $index);
        $template->setValue("NOM#{$index}", $row['nom_prenoms']); // PAS htmlspecialchars
    }

    // Vider tout tampon pour éviter caractères parasites
    if (ob_get_length()) ob_end_clean();

    $filename = "FICHE_DE_COTISATION_{$groupe}.docx";

    // Headers pour forcer le téléchargement
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
    header("Cache-Control: must-revalidate");
    header("Pragma: public");

    // Sauvegarde directement dans le flux de sortie
    $template->saveAs("php://output");

    logAction($pdo, $groupe, "Export cotisation", "Fichier généré et téléchargé : $filename");
    exit();

} catch (Exception $e) {
    if (isset($pdo)) logAction($pdo, $groupe, "Export cotisation", "Erreur : " . $e->getMessage());
    http_response_code(500);
    echo "Erreur lors de la génération de la fiche : " . $e->getMessage();
    exit();
}
