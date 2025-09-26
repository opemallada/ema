<?php
session_start();

require_once 'vendor/autoload.php'; // PHPWord
use PhpOffice\PhpWord\IOFactory;

if (!isset($_SESSION['groupe'])) {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];
$message = "";
$errors = [];
$importedData = [];

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=enfance_missionnaire;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur connexion DB : " . $e->getMessage());
}

// Fonction pour récupérer le texte d'une cellule Word
function getCellText($cell) {
    $text = '';
    foreach ($cell->getElements() as $element) {
        $class = get_class($element);
        if (method_exists($element, 'getText')) {
            $text .= $element->getText() . ' ';
        } elseif ($class === 'PhpOffice\PhpWord\Element\TextRun') {
            foreach ($element->getElements() as $sub) {
                if (method_exists($sub, 'getText')) {
                    $text .= $sub->getText() . ' ';
                }
            }
        }
    }
    return trim($text);
}

// Traitement du fichier Word
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];

    if (isset($_FILES['doc_file']) && $_FILES['doc_file']['error'] === 0) {
        $fileTmpPath = $_FILES['doc_file']['tmp_name'];
        $fileName = $_FILES['doc_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExtension !== 'docx') {
            $errors[] = "Seuls les fichiers Word (.docx) sont acceptés.";
        } else {
            try {
                $phpWord = IOFactory::load($fileTmpPath);
                $sections = $phpWord->getSections();
                $tables = $sections[0]->getElements();

                $table = null;
                foreach ($tables as $element) {
                    if (get_class($element) === 'PhpOffice\PhpWord\Element\Table') {
                        $table = $element;
                        break;
                    }
                }

                if (!$table) {
                    $errors[] = "Aucun tableau trouvé dans le fichier Word.";
                } else {
                    $rows = $table->getRows();
                    $importedCount = 0;

                    foreach ($rows as $i => $row) {
                        if ($i === 0) continue; // Ignorer l'en-tête

                        $cells = $row->getCells();
                        $data = [];
                        foreach ($cells as $cell) {
                            $data[] = getCellText($cell);
                        }

                        if (empty($data[0])) {
                            $errors[] = "Ligne ".($i+1)." : Nom et Prénoms vide.";
                            continue;
                        }

                        $sql = "INSERT INTO membres 
                            (groupe, type, nom_prenoms, date_naissance, niveau_profession, catholicite, ceb, grade_titre, contacts)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                        $stmt = $pdo->prepare($sql);
                        $stmt->execute([
                            $groupe,
                            $type,
                            $data[0],
                            $data[1] ?? '',
                            $data[2] ?? '',
                            $data[3] ?? '',
                            $data[4] ?? '',
                            $data[5] ?? '',
                            $data[6] ?? ''
                        ]);

                        $importedCount++;
                        $importedData[] = [
                            'num' => $importedCount,
                            'nom_prenoms' => $data[0],
                            'date_naissance' => $data[1] ?? '',
                            'niveau_profession' => $data[2] ?? '',
                            'degre_catholicite' => $data[3] ?? '',
                            'ceb' => $data[4] ?? '',
                            'grade_titre' => $data[5] ?? '',
                            'contacts' => $data[6] ?? '',
                            'type' => $type
                        ];
                    }

                    $message = "$importedCount ligne(s) importée(s) avec succès pour le groupe <strong>$groupe</strong> ($type).";
                }

            } catch (Exception $e) {
                $errors[] = "Erreur lors de la lecture du fichier Word : ".$e->getMessage();
            }
        }
    } else {
        $errors[] = "Veuillez sélectionner un fichier Word (.docx) à importer.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Importer un fichier EMA - <?php echo htmlspecialchars($groupe); ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    * { box-sizing: border-box; margin:0; padding:0; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f0f2f5; }

    header { background:#006400; color:#fff; padding:25px 15px; text-align:center; border-bottom:5px solid #2F5597; animation:fadeInDown 1s ease; }
    header h1 { margin:0; font-size:28px; font-weight:bold; }

    main { padding:30px 20px; max-width:950px; margin:auto; background:#fff; border-radius:12px; box-shadow:0 6px 25px rgba(0,0,0,0.15); animation:fadeIn 1s ease; }

    .instructions { font-size:16px; color:#555; margin-bottom:25px; text-align:center; }

    /* Form */
    form { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:20px; }
    form .form-group { flex:1 1 45%; display:flex; flex-direction:column; }
    form label { font-weight:600; margin-bottom:6px; }
    form input, form select { padding:12px; border-radius:8px; border:1px solid #ccc; transition:0.3s; }
    form input:focus, form select:focus { border-color:#228B22; box-shadow:0 0 8px rgba(34,139,34,0.3); outline:none; }

    .btn-custom { background:#006400; color:#fff; font-weight:600; padding:14px 20px; border:none; border-radius:8px; cursor:pointer; transition:0.3s; display:inline-flex; align-items:center; gap:10px; justify-content:center; }
    .btn-custom:hover { background:#228B22; transform:translateY(-2px); box-shadow:0 5px 15px rgba(34,139,34,0.3); }

    .message, .error { text-align:center; padding:12px 15px; border-radius:8px; font-weight:500; margin-bottom:20px; animation:popupFade 0.5s ease; }
    .message { background:#d4edda; color:#155724; }
    .error { background:#f8d7da; color:#721c24; }

    .table-responsive { margin-top:30px; overflow-x:auto; }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:10px; border:1px solid #ccc; text-align:center; font-size:14px; }
    th { background:#006400; color:#fff; }
    tr:nth-child(even){ background:#f9f9f9; }

    .back-link { text-align:center; margin-top:25px; }
    .back-link a { text-decoration:none; color:#006400; font-weight:600; transition:0.3s; }
    .back-link a:hover { color:#228B22; }

    /* Animations */
    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
    @keyframes fadeInDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
    @keyframes popupFade { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }

    /* Responsive */
    @media(max-width:768px){
        form .form-group { flex:1 1 100%; }
        header h1 { font-size:22px; }
        table { font-size:13px; }
    }
</style>
</head>
<body>

<header>
    <h1>Importer un fichier Word pour les inscriptions du groupe <?php echo htmlspecialchars($groupe); ?></h1>
</header>

<main>
<p class="instructions">
<strong>Instructions :</strong> Importez un fichier Word (.docx) contenant un tableau avec les colonnes : 
<em>Nom et Prénoms | Date de naissance | Niveau/Profession | Degré de catholicité | CEB | Grade/Titre | Contacts</em>.
</p>

<?php if ($message): ?>
<div class="message"><?php echo $message; ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="error">
    <?php foreach ($errors as $err): ?>
        <p><?php echo $err; ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="type">Type de membre :</label>
        <select name="type" id="type" required>
            <option value="">-- Sélectionnez --</option>
            <option value="enfant">Enfant</option>
            <option value="animateur">Animateur/Animatrice</option>
        </select>
    </div>
    <div class="form-group">
        <label for="doc_file">Fichier Word (.docx) :</label>
        <input type="file" name="doc_file" id="doc_file" accept=".docx" required>
    </div>
    <div style="flex:1 1 100%; text-align:center;">
        <button type="submit" class="btn-custom"><i class="fas fa-file-import"></i> Importer</button>
    </div>
</form>

<?php if (!empty($importedData)): ?>
<div class="table-responsive">
<h3 class="text-center mt-4">Données importées</h3>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nom et Prénoms</th>
            <th>Date de naissance</th>
            <th>Niveau/Profession</th>
            <th>Degré de catholicité</th>
            <th>CEB</th>
            <th>Grade/Titre</th>
            <th>Contacts</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($importedData as $row): ?>
        <tr>
            <td><?php echo $row['num']; ?></td>
            <td><?php echo $row['nom_prenoms']; ?></td>
            <td><?php echo $row['date_naissance']; ?></td>
            <td><?php echo $row['niveau_profession']; ?></td>
            <td><?php echo $row['degre_catholicite']; ?></td>
            <td><?php echo $row['ceb']; ?></td>
            <td><?php echo $row['grade_titre']; ?></td>
            <td><?php echo $row['contacts']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php endif; ?>

<div class="back-link">
    <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Retour au tableau de bord</a>
</div>

</main>
</body>
</html>
