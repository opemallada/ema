<?php
// aumonerie.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Équipe de l'Aumônerie - EMA</title>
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
        max-width: 800px;
        margin: auto;
        padding: 40px 20px;
    }

    h2 {
        color: #006400;
        text-align: center;
        margin-bottom: 30px;
        font-size: 26px;
    }

    .member-container {
        display: grid;
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .member-card {
        background: #fff;
        padding: 25px 20px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        text-align: center;
        opacity: 0;
        transform: translateX(0);
        transition: all 0.8s ease-out;
    }

    /* Alternance gauche/droite */
    .member-card.left { transform: translateX(-80px); }
    .member-card.right { transform: translateX(80px); }

    .member-card.visible {
        transform: translateX(0);
        opacity: 1;
    }

    .member-card h3 {
        color: #006400;
        margin-bottom: 12px;
        font-size: 18px;
    }
    .member-card i { color: #006400; margin-right: 8px; }
    .member-card p { font-size: 15px; margin: 6px 0; }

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

    @media (max-width: 600px) {
        header { padding: 30px 15px; }
        header h1 { font-size: 24px; }
        main { padding: 30px 15px; }
        h2 { font-size: 22px; margin-bottom: 20px; }
        .member-card { padding: 18px; }
        .member-card h3 { font-size: 16px; }
        .member-card p { font-size: 14px; }
        .back-btn { width: 100%; justify-content: center; }
    }
</style>
</head>
<body>

<header>
    <h1>Équipe de l'Aumônerie</h1>
</header>

<main>
    <h2>Présentation de l'Équipe de l'Aumônerie</h2>

    <div class="member-container">
        <!-- Aumônier -->
        <div class="member-card left">
            <h3><i class="fas fa-cross"></i> Aumônier</h3>
            <p><strong>Nom :</strong> Père Chirac Dieu-donné DAKIN</p>
            <p>Accompagne spirituellement les enfants et les animateurs dans leur mission.</p>
        </div>

        <!-- Sœur Conseillère -->
        <div class="member-card right">
            <h3><i class="fas fa-hands"></i> Sœur Conseillère</h3>
            <p><strong>Nom :</strong> Sœur Marie-Joseph ZANCLAN</p>
            <p>Apporte un appui moral, spirituel et éducatif aux groupes de l’Enfance Missionnaire.</p>
        </div>

        <!-- Porte-Parole -->
        <div class="member-card left">
            <h3><i class="fas fa-microphone"></i> Porte-Parole</h3>
            <p><strong>Nom :</strong> Fofo Modérant ADANNOU</p>
            <p>Assure la communication officielle de l’Aumônerie auprès des enfants, animateurs et instances paroissiales.</p>
        </div>
    </div>

    <div style="text-align:center;">
        <a href="equipes.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour aux équipes</a>
    </div>
</main>

<script>
// Animation des cartes depuis gauche/droite au scroll
function revealCards() {
    const cards = document.querySelectorAll('.member-card');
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
