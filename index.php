<?php
// index.php - Page d'accueil Enfance Missionnaire
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Accueil EMA</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f4f9;
        color: #333;
        line-height: 1.6;
        overflow-x: hidden;
    }

    header {
        background: #006400;
        color: #fff;
        padding: 40px 20px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    header h1 { font-size: 36px; margin-bottom: 10px; }
    header p { font-size: 18px; }

    /* Animation texte défilant */
    .marquee-container {
        width: 100%;
        overflow: hidden;
        white-space: nowrap;
        box-sizing: border-box;
        margin-top: 15px;
    }
    .marquee-text {
        display: inline-block;
        padding-left: 100%;
        font-size: 18px;
        font-weight: 500;
        color: #fff;
        animation: marquee 15s linear infinite;
    }
    @keyframes marquee {
        0% { transform: translateX(0%); }
        100% { transform: translateX(-100%); }
    }

    main {
        padding: 50px 20px;
        max-width: 1200px;
        margin: auto;
    }

    h2, h3, h4 { color: #006400; margin-bottom: 20px; }
    h2 { font-size: 28px; }
    h4 { font-size: 20px; font-weight: normal; }

    .section-accueil { text-align: center; }
    .section-accueil p { font-size: 17px; margin-bottom: 30px; line-height: 1.7; }

    .btn-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #006400;
        color: #fff;
        padding: 18px 30px;
        font-size: 18px;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.4s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }
    .btn::before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.2);
        transform: skewX(-20deg);
        transition: 0.5s;
    }
    .btn:hover::before { left: 200%; }
    .btn:hover { background: #228B22; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }

    footer {
        background: #333;
        color: #fff;
        text-align: center;
        padding: 25px 15px;
        font-size: 14px;
        line-height: 1.5;
    }

    @media (max-width: 992px) {
        header h1 { font-size: 30px; }
        header p { font-size: 16px; }
        .btn { font-size: 16px; padding: 15px 25px; }
        h2 { font-size: 24px; }
        h4 { font-size: 18px; }
        .section-accueil p { font-size: 16px; }
        .marquee-text { font-size: 16px; }
    }

    @media (max-width: 600px) {
        header { padding: 30px 15px; }
        header h1 { font-size: 24px; }
        header p { font-size: 14px; }
        main { padding: 30px 15px; }
        h2 { font-size: 22px; }
        h4 { font-size: 16px; }
        .section-accueil p { font-size: 15px; }
        .btn-container { flex-direction: column; gap: 15px; }
        .btn { width: 100%; padding: 14px 20px; font-size: 16px; }
        footer { font-size: 13px; padding: 20px 10px; }
    }
</style>
</head>
<body>

<header>
    <h1>Enfance Missionnaire</h1>
    <p>Paroisse Sainte Jeanne d'Arc d'Allada</p>
    <div class="marquee-container">
        <div class="marquee-text">Bienvenue sur le site officiel de l'Enfance Missionnaire de la paroisse Sainte Jeanne d'Arc d'Allada! Inscrivez vos enfants et animateurs dès maintenant !</div>
    </div>
</header>

<main>
    <section class="section-accueil">
        <h2><strong>INSCRIPTIONS MISSIONNAIRES - ANNÉE PASTORALE 2025-2026</strong></h2>
        <p>
            Ce site permet de gérer les inscriptions des <strong>enfants</strong> et des 
            <strong>animateurs</strong> de chaque groupe d'enfants de la paroisse. Vous pouvez faire les inscriptions individuellement 
            ou importer un fichier Word conforme.
        </p>

        <div class="btn-container">
            <a href="login.php" class="btn"><i class="fas fa-user-lock"></i> Espace Responsable de groupe</a>
            <a href="documents.php" class="btn"><i class="fas fa-file-alt"></i>Fichiers à télécharger</a>
            <a href="equipes.php" class="btn"><i class="fas fa-users-cog"></i> Les équipes et bureaux</a>
        </div>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> OPEM - Allada</p>
    <p>Contacts : +229 01 90 82 75 32 / +229 01 98 64 22 89 | Email : opemallada@gmail.com</p>
</footer>

</body>
</html>
