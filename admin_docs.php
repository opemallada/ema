<?php
session_start();
require_once 'db.php';

// Vérification connexion
if (!isset($_SESSION['coordination'])) {
    header("Location: login_coordination.php");
    exit;
}

// Upload document
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichier'])) {
    $titre = $_POST['titre'];
    $file = $_FILES['fichier'];

    if ($file['error'] === 0) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nomFichier = time() . "_" . basename($file['name']);
        move_uploaded_file($file['tmp_name'], "uploads/" . $nomFichier);

        $stmt = $pdo->prepare("INSERT INTO documents (titre, fichier, type) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $nomFichier, strtolower($ext)]);
    }
    header("Location: admin_docs.php");
    exit;
}

// Suppression
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT fichier FROM documents WHERE id=?");
    $stmt->execute([$id]);
    $doc = $stmt->fetch();
    if ($doc) {
        unlink("uploads/" . $doc['fichier']);
        $pdo->prepare("DELETE FROM documents WHERE id=?")->execute([$id]);
    }
    header("Location: admin_docs.php");
    exit;
}

// Liste des fichiers
$stmt = $pdo->query("SELECT * FROM documents ORDER BY date_ajout DESC");
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des Documents</title>
<style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
    h1 { color: #006400; }
    form { margin-bottom: 30px; background: #fff; padding: 20px; border-radius: 8px; }
    input, button { margin: 5px 0; padding: 10px; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background: #006400; color: #fff; }
    a { color: red; text-decoration: none; }
</style>
</head>
<body>
<h1>Gestion des Documents</h1>

<form method="post" enctype="multipart/form-data">
    <label>Titre du document :</label><br>
    <input type="text" name="titre" required><br>
    <label>Fichier :</label><br>
    <input type="file" name="fichier" required><br>
    <button type="submit">Ajouter</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Fichier</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    <?php foreach ($docs as $doc): ?>
        <tr>
            <td><?= $doc['id'] ?></td>
            <td><?= htmlspecialchars($doc['titre']) ?></td>
            <td><?= htmlspecialchars($doc['fichier']) ?></td>
            <td><?= $doc['date_ajout'] ?></td>
            <td><a href="?delete=<?= $doc['id'] ?>" onclick="return confirm('Supprimer ce document ?')">Supprimer</a></td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
