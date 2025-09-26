<?php
// commissions.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Responsables des Commissions - EMA</title>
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
        max-width: 1000px;
        margin: auto;
        padding: 40px 20px;
    }

    h2 {
        color: #006400;
        text-align: center;
        margin-bottom: 30px;
        font-size: 26px;
    }

    .commission-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
    }

    .commission-card {
        background: #fff;
        padding: 25px 20px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        opacity: 0;
        transform: translateX(0);
        transition: all 0.8s ease-out;
    }

    /* Alternance gauche/droite */
    .commission-card.left { transform: translateX(-80px); }
    .commission-card.right { transform: translateX(80px); }

    .commission-card.visible {
        transform: translateX(0);
        opacity: 1;
    }

    .commission-card h3 {
        color: #006400;
        margin-bottom: 12px;
        font-size: 18px;
    }
    .commission-card i { color: #006400; margin-right: 8px; }
    .commission-card p { font-size: 15px; margin: 6px 0; }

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
        .commission-card { padding: 20px; }
        .commission-card h3 { font-size: 17px; }
        .commission-card p { font-size: 14px; }
        .back-btn { font-size: 15px; padding: 10px 20px; }
    }

    @media (max-width: 600px) {
        header { padding: 30px 15px; }
        header h1 { font-size: 24px; }
        main { padding: 30px 15px; }
        h2 { font-size: 22px; margin-bottom: 20px; }
        .commission-container { gap: 20px; }
        .commission-card { padding: 18px; }
        .commission-card h3 { font-size: 16px; }
        .commission-card p { font-size: 13px; }
        .back-btn { width: 100%; justify-content: center; }
    }
</style>
</head>
<body>

<header>
    <h1>Responsables des Commissions</h1>
</header>

<main>
    <h2>Présentation des Responsables de chaque commission</h2>

    <div class="commission-container">
        <!-- Formation spirituelle -->
        <div class="commission-card left">
            <h3><i class="fas fa-pray"></i> Formation spirituelle et animation de la vie liturgique</h3>
            <p><strong>Responsable :</strong> Boris APLOGAN</p>
            <p><strong>Groupe :</strong> Samuel</p>
        </div>

        <!-- Activités socio-culturelles -->
        <div class="commission-card right">
            <h3><i class="fas fa-theater-masks"></i> Activités socio-culturelles</h3>
            <p><strong>Responsable :</strong> Géraud AGOSSOU</p>
            <p><strong>Groupe :</strong> Chorale des Enfants</p>
        </div>

        <!-- Finances -->
        <div class="commission-card left">
            <h3><i class="fas fa-coins"></i> Finances et auto-prise en charge</h3>
            <p><strong>Responsable :</strong> Glorieuse AVOCE</p>
            <p><strong>Groupe :</strong> Lecteurs Juniors</p>
        </div>

        <!-- Restauration -->
        <div class="commission-card right">
            <h3><i class="fas fa-utensils"></i> Restauration</h3>
            <p><strong>Responsable :</strong> Belvida DONVIDE</p>
            <p><strong>Groupe :</strong> MADEB</p>
        </div>

        <!-- Organisation -->
        <div class="commission-card left">
            <h3><i class="fas fa-tasks"></i> Organisation</h3>
            <p><strong>Responsable :</strong> Mauricette AGOUGOU</p>
            <p><strong>Groupe :</strong> MADEB</p>
        </div>

        <!-- Sécurité/Santé -->
        <div class="commission-card right">
            <h3><i class="fas fa-shield-alt"></i> Sécurité, Santé & Affaires sociales</h3>
            <p><strong>Responsable :</strong> Gildas FANOU-BOKO</p>
            <p><strong>Groupe :</strong> Chorale des Enfants</p>
        </div>

        <!-- Communication -->
        <div class="commission-card left">
            <h3><i class="fas fa-bullhorn"></i> Communication & Archives</h3>
            <p><strong>Responsable :</strong> Gloria Colombe HOUNMENOU</p>
            <p><strong>Groupe :</strong> Lecteurs Juniors</p>
        </div>
    </div>

    <div style="text-align:center;">
        <a href="equipes.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour aux équipes</a>
    </div>
</main>

<script>
// Animation des cartes depuis gauche/droite au scroll
function revealCards() {
    const cards = document.querySelectorAll('.commission-card');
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
