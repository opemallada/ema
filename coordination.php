<?php
// coordination.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Coordination - EMA</title>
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
    header h1 {
        font-size: 32px;
        margin-bottom: 10px;
    }

    main {
        max-width: 1200px;
        margin: auto;
        padding: 40px 20px;
    }

    h2 {
        color: #006400;
        margin-bottom: 30px;
        text-align: center;
        font-size: 28px;
    }

    .card-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    /* Animation initiale des cartes */
    .card {
        background: #fff;
        padding: 25px 20px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        text-align: center;
        opacity: 0;
        transform: translateX(0);
        transition: transform 0.8s ease-out, opacity 0.8s ease-out, box-shadow 0.4s, transform 0.4s;
    }

    /* Alternance gauche/droite */
    .card.left { transform: translateX(-50px); }
    .card.right { transform: translateX(50px); }

    .card.visible {
        transform: translateX(0);
        opacity: 1;
    }

    .card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }

    .card img {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
        border: 3px solid #006400;
        transition: transform 0.3s ease;
    }
    .card:hover img { transform: scale(1.1); }

    .card h4 { margin-bottom: 5px; font-size: 20px; color: #006400; }
    .card h5 { margin-bottom: 15px; font-size: 16px; color: #444; font-weight: 500; }
    .card p { font-size: 14px; color: #555; line-height: 1.5; }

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
        .card h5 { font-size: 15px; }
        .card p { font-size: 13px; }
        .back-btn { font-size: 15px; padding: 10px 20px; }
    }

    @media (max-width: 600px) {
        header { padding: 30px 15px; }
        header h1 { font-size: 24px; }
        main { padding: 30px 15px; }
        h2 { font-size: 22px; margin-bottom: 20px; }
        .card-container { gap: 20px; }
        .card { padding: 18px; }
        .card img { width: 110px; height: 110px; }
        .card h4 { font-size: 16px; }
        .card h5 { font-size: 14px; }
        .card p { font-size: 13px; }
        .back-btn { width: 100%; justify-content: center; }
    }
</style>
</head>
<body>

<header>
    <h1>Coordination paroissiale de l'Enfance Missionnaire</h1>
    <h3>Mandature : 2025 - 2027</h3>
</header>

<main>
    <h2>Membres de la Coordination</h2>
    
    <div class="card-container">
        <div class="card left">
            <img src="images/coordination/Marthinien.jpg" alt="Marthinien AGOSSOU">
            <h4>Marthinien AGOSSOU</h4>
            <h5>Coordonnateur</h5>
            <p>Il assure la direction et la supervision de toutes les activités de l’Enfance Missionnaire, veille à la bonne organisation et coordonne l’action des autres membres du bureau.</p>
        </div>
        <div class="card right">
            <img src="images/coordination/Come.jpg" alt="Marie-Côme LANTEFAN">
            <h4>Marie-Côme LANTEFAN</h4>
            <h5>Secrétaire Général</h5>
            <p>Il rédige les comptes rendus, gère la correspondance et veille à la bonne transmission des informations entre les groupes et la coordination.</p>
        </div>
        <div class="card left">
            <img src="images/coordination/glorieuse.jpg" alt="Glorieuse AVOCE">
            <h4>Glorieuse AVOCE</h4>
            <h5>Trésorière Générale</h5>
            <p>Elle est responsable de la gestion financière : cotisations, dépenses et rapports financiers, en toute transparence.</p>
        </div>
        <div class="card right">
            <img src="images/coordination/marius.jpg" alt="Marius ALIMAN">
            <h4>Marius ALIMAN</h4>
            <h5>Organisateur Général</h5>
            <p>Il planifie les activités et événements missionnaires, s’assure de leur bonne exécution et mobilise les membres pour une participation active.</p>
        </div>
        <div class="card left">
            <img src="images/coordination/mauricette.jpg" alt="Mauricette AGOUGOU">
            <h4>Mauricette AGOUGOU</h4>
            <h5>Organisatrice Générale Adjointe</h5>
            <p>Elle assiste l’Organisateur Général et prend le relais en cas de besoin, contribuant à l’organisation des activités.</p>
        </div>
    </div>

    <div style="text-align:center;">
        <a href="equipes.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour aux équipes</a>
    </div>
</main>

<script>
// Animation des cartes qui glissent depuis gauche/droite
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
