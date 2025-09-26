<?php
// equipes.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Les équipes et bureaux - EMA</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f4f4f9;
        color: #333;
        line-height: 1.6;
    }

    header {
        background: #006400;
        color: #fff;
        padding: 40px 20px;
        text-align: center;
    }
    header h1 { font-size: 32px; }

    main {
        max-width: 1100px;
        margin: auto;
        padding: 40px 20px;
    }

    h2 {
        color: #006400;
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }

    .card-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    /* Cartes initialement invisibles et déplacées */
    .card {
        background: #fff;
        padding: 25px 20px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        text-align: center;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
        opacity: 0;
        transform: translateX(0);
        transition: all 0.8s ease-out;
        display: block;
    }

    .card.left { transform: translateX(-80px); }
    .card.right { transform: translateX(80px); }

    .card.visible {
        transform: translateX(0);
        opacity: 1;
    }

    .card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }

    .card i {
        font-size: 40px;
        color: #006400;
        margin-bottom: 12px;
        transition: transform 0.3s ease;
    }
    .card:hover i { transform: scale(1.2); }

    .card h4 { margin-bottom: 10px; font-size: 20px; }
    .card p { font-size: 14px; color: #555; }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 40px;
        background: #006400;
        color: #fff;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .back-btn:hover {
        background: #228B22;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    }
    .back-btn i { margin-right: 8px; }

    @media (max-width: 992px) {
        header h1 { font-size: 28px; }
        h2 { font-size: 24px; margin-bottom: 25px; }
        .card { padding: 20px; }
        .card h4 { font-size: 18px; }
        .card p { font-size: 13px; }
        .back-btn { font-size: 15px; padding: 10px 20px; }
    }

    @media (max-width: 600px) {
        header { padding: 30px 15px; }
        header h1 { font-size: 24px; }
        main { padding: 30px 15px; }
        h2 { font-size: 22px; margin-bottom: 20px; }
        .card { padding: 18px; }
        .card i { font-size: 35px; }
        .card h4 { font-size: 16px; }
        .card p { font-size: 13px; }
        .back-btn { width: 100%; justify-content: center; }
    }
</style>
</head>
<body>

<header>
    <h1>Les équipes et bureaux au sein de l'Enfance Missionnaire</h1>
</header>

<main>
    <h2>Découvrez les différents bureaux et équipes au sein de l'Enfance Missionnaire paroissiale</h2>
    <div class="card-container">
        <a href="coordination.php" class="card left">
            <i class="fas fa-users-cog"></i>
            <h4>Coordination paroissiale de l'Enfance Missionnaire</h4>
            <p>Présentation des membres du bureau de coordination et leurs rôles.</p>
        </a>

        <a href="groupes.php" class="card right">
            <i class="fas fa-chalkboard-teacher"></i>
            <h4>Bureau des groupes</h4>
            <p>Responsables et animateurs des différents groupes de la paroisse.</p>
        </a>

        <a href="commissions.php" class="card left">
            <i class="fas fa-people-arrows"></i>
            <h4>Responsables des commissions</h4>
            <p>Liste des responsables des différentes commissions de l'année pastorale 2025-2026.</p>
        </a>

        <a href="aumonerie.php" class="card right">
            <i class="fas fa-pray"></i>
            <h4>Équipe de l'aumônerie</h4>
            <p>Les membres de l'aumônerie qui accompagnent les enfants et les animateurs.</p>
        </a>
    </div>

    <div style="text-align:center;">
        <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
    </div>
</main>

<script>
// Animation des cartes depuis gauche/droite au scroll
function revealCards() {
    const cards = document.querySelectorAll('.card');
    const windowBottom = window.innerHeight;

    cards.forEach(card => {
        const cardTop = card.getBoundingClientRect().top;
        if (cardTop < windowBottom - 50) {
            card.classList.add('visible');
        }
    });
}

window.addEventListener('scroll', revealCards);
window.addEventListener('load', revealCards);
</script>

</body>
</html>
