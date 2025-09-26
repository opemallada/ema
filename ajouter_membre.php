<?php
session_start();

if (!isset($_SESSION['groupe'])) {
    header("Location: login.php");
    exit();
}

$groupe = $_SESSION['groupe'];
$message = "";
$error = "";

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=enfance_missionnaire;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur connexion DB : " . $e->getMessage());
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type']; // enfant ou animateur
    $nom_prenoms = trim($_POST['nom_prenoms']);
    $date_naissance = trim($_POST['date_naissance']);
    $niveau_profession = trim($_POST['niveau_profession']);
    $degre_catholicite = trim($_POST['degre_catholicite']);
    $ceb = trim($_POST['ceb']);
    $grade_titre = trim($_POST['grade_titre']);
    $contacts = trim($_POST['contacts']);

    if (empty($nom_prenoms) || empty($date_naissance) || empty($type)) {
        $error = "Veuillez remplir au minimum le type, le nom et la date de naissance.";
    } else {
        $sql = "INSERT INTO membres 
                (groupe, type, nom_prenoms, date_naissance, niveau_profession, catholicite, ceb, grade_titre, contacts) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $groupe,
            $type,
            $nom_prenoms,
            $date_naissance,
            $niveau_profession,
            $degre_catholicite,
            $ceb,
            $grade_titre,
            $contacts
        ]);

        $message = "L' $type <strong>$nom_prenoms</strong> a été ajouté avec succès au groupe <strong>$groupe</strong>.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscrire un membre EMA- <?php echo htmlspecialchars($groupe); ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    * { box-sizing: border-box; margin:0; padding:0; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }

    /* Header */
    header { background:#006400; color:#fff; padding:25px 15px; text-align:center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    header h1 { font-weight:700; font-size:1.8em; animation: fadeInDown 1s ease; }

    /* Main container */
    main { padding:30px; max-width:650px; margin:40px auto; background:#fff; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.15); animation: fadeIn 1s ease; }

    h2 { color:#006400; text-align:center; margin-bottom:20px; font-weight:600; }

    /* Form */
    form { display:flex; flex-direction:column; gap:18px; }
    label { font-weight:600; color:#333; }
    input, select { padding:12px 14px; border-radius:8px; border:1px solid #ccc; width:100%; font-size:15px; transition: all 0.3s; }
    input:focus, select:focus { border-color:#228B22; box-shadow:0 0 8px rgba(34,139,34,0.3); outline:none; }

    /* Button */
    .btn { padding:14px; background:#006400; color:#fff; border:none; border-radius:8px; font-size:16px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px; font-weight:600; transition: all 0.3s; }
    .btn:hover { background:#228B22; transform: translateY(-2px); box-shadow:0 5px 15px rgba(34,139,34,0.3); }

    /* Back link */
    .link-back { margin-top:25px; text-align:center; }
    .link-back a { text-decoration:none; color:#006400; font-weight:600; transition: all 0.3s; }
    .link-back a:hover { color:#228B22; }

    /* Success popup */
    .popup-success { position:fixed; top:20px; left:50%; transform:translateX(-50%); background:#28a745; color:#fff; padding:15px 25px; border-radius:8px; box-shadow:0 5px 15px rgba(0,0,0,0.3); font-weight:600; display:none; z-index:1000; animation: popupFade 0.5s ease; }

    /* Animations */
    @keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
    @keyframes fadeInDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
    @keyframes popupFade { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
    @keyframes shake { 0%,100%{transform:translateX(0);} 25%{transform:translateX(-5px);} 50%{transform:translateX(5px);} 75%{transform:translateX(-5px);} }

    /* Responsive */
    @media(max-width:700px){
        main { padding:20px; margin:20px auto; }
        input, select { font-size:14px; }
        .btn { font-size:14px; padding:12px; }
        header h1 { font-size:1.5em; }
    }
</style>
</head>
<body>

<header>
    <h1>Inscrire un membre au groupe <?php echo htmlspecialchars($groupe); ?></h1>
</header>

<main>
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="type">Type de membre :</label>
        <select name="type" id="type" required>
            <option value="">-- Sélectionnez --</option>
            <option value="enfant">Enfant</option>
            <option value="animateur">Animateur/Animatrice</option>
        </select>

        <label for="nom_prenoms">Nom et Prénoms :</label>
        <input type="text" name="nom_prenoms" id="nom_prenoms" required>

        <label for="date_naissance">Date de naissance :</label>
        <input type="date" name="date_naissance" id="date_naissance" required>

        <label for="niveau_profession">Niveau d'étude / Profession :</label>
        <input type="text" name="niveau_profession" id="niveau_profession">

        <label for="degre_catholicite">Degré de catholicité :</label>
        <input type="text" name="degre_catholicite" id="degre_catholicite">

        <label for="ceb">CEB :</label>
        <input type="text" name="ceb" id="ceb">

        <label for="grade_titre">Grade / Titre :</label>
        <input type="text" name="grade_titre" id="grade_titre">

        <label for="contacts">Contacts (téléphone / email) :</label>
        <input type="text" name="contacts" id="contacts">

        <button type="submit" class="btn"><i class="fas fa-save"></i> Enregistrer</button>
    </form>

    <div class="link-back">
        <a href="dashboard.php">← Retour au tableau de bord</a>
    </div>
</main>

<!-- Popup succès -->
<div id="popupSuccess" class="popup-success"><?php echo $message; ?></div>

<script>
    // Affiche le popup si message existe
    <?php if ($message): ?>
        const popup = document.getElementById('popupSuccess');
        popup.style.display = 'block';
        setTimeout(() => {
            popup.style.display = 'none';
        }, 2500);
    <?php endif; ?>
</script>

</body>
</html>
