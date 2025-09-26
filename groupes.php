<?php
// groupes.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bureau des Groupes - EMA</title>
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
    }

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

    .group-card {
        background: #fff;
        padding: 25px 20px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        margin-bottom: 25px;
        opacity: 0;
        transform: translateX(0);
        transition: transform 0.8s ease-out, opacity 0.8s ease-out;
    }

    .group-card.left { transform: translateX(-50px); }
    .group-card.right { transform: translateX(50px); }

    .group-card.visible {
        transform: translateX(0);
        opacity: 1;
    }

    .group-card h3 {
        color: #006400;
        margin-bottom: 12px;
        font-size: 20px;
    }

    .group-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .group-card ul li {
        padding: 6px 0;
        font-size: 15px;
        border-bottom: 1px solid #eee;
    }
    .group-card ul li:last-child {
        border-bottom: none;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 30px;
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
        .group-card { padding: 20px; }
        .group-card h3 { font-size: 18px; }
        .group-card ul li { font-size: 14px; }
        .back-btn { font-size: 15px; padding: 10px 20px; }
    }

    @media (max-width: 600px) {
        header { padding: 30px 15px; }
        header h1 { font-size: 24px; }
        main { padding: 30px 15px; }
        h2 { font-size: 22px; margin-bottom: 20px; }
        .group-card { padding: 18px; }
        .group-card h3 { font-size: 16px; }
        .group-card ul li { font-size: 13px; }
        .back-btn { width: 100%; justify-content: center; }
    }
</style>
</head>
<body>

<header>
    <h1>Bureau des Groupes</h1>
</header>

<main>
    <h2>Présentation des membres du bureau de chaque groupe</h2>

    <?php
    $groups = [
        ['title'=>'Samuel','icon'=>'fas fa-users','members'=>[
            'Coordonnateur : Fr Boris Kévin APLOGAN',
            'Premier formateur : Fr Padre-Pio AKOTOSSODE',
            'Secrétaire : Fr Nérance AGBAHOUMBO',
            'Deuxième formateur : Fr Chancelin AMEDJIKO',
            'Trésorier : Fr Jeorciano DJEMEKO',
            'Organisateur : Fr Euloge VODOUNOU'
        ]],
        ['title'=>'Lecteurs Juniors','icon'=>'fas fa-book-reader','members'=>[
            'Coordonnatrice : Sr Mary-Lyse HOUESSOU',
            'Secrétaire : Sr Emmanuella SATOLA',
            'Chargée des Affaires Spirituelles et de la Formation : Sr Elsy Firmine KPONOU',
            'Trésorière : Sr Fierté AGBANGLA',
            'Organisateur : Fr Marie-Eudes KITTI'
        ]],
        ['title'=>'Chorale des Enfants','icon'=>'fas fa-music','members'=>[
            'Coordonnateur : Fr Marie-Côme LANTEFAN',
            'Secrétaire Générale : Sr Floriane HOUESSOU',
            'Secrétaire Générale Adjointe : Sr Marie-Joseph HOUESSOU',
            'Trésorière Générale : Sr Floriane VIGAN',
            'Trésorière Générale Adjointe : Sr Florysse CHABI',
            'Organisateur : Fr Gildas FANOU-BOKO'
        ]],
        ['title'=>'Scout Enfant','icon'=>'fas fa-campground','members'=>[
            'Chef de groupe : Chef Amos KADJA',
            'Chef de groupe adjoint : Chef Marcelo DADELE',
            'Secrétaire Général : Chef Luc ASSOHOTO',
            'Trésorière Générale : Cheftaine Marie-Jeanne ARO',
            'Organisateur Général : Chef Molette DADELE',
            'Organisateur Général Adjoint : Chef Alphred GBADESSI',
            'Chargée des Affaire féminin : Cheftaine Carine HODEHOU'
        ]],
        ['title'=>'MADEB','icon'=>'fas fa-cross','members'=>[
            'Coordonnatrice : Sr Belvida DONVIDE',
            'Suppléante : Sr Mariette AMEDJIKO'
            
        ]],
        ['title'=>'Notre Dame de Fatima','icon'=>'fas fa-church','members'=>[
            'Coordonnateur : '
        ]],
        ['title'=>'Légion de Marie Enfant','icon'=>'fas fa-hands-praying','members'=>[
           
        ]],
        ['title'=>'Maman Chérie','icon'=>'fas fa-heart','members'=>[
            'Animateur Principal : Fr Éric AGBAYAHOUN',
            'Accompagnatrice : Sr Anicette MEDJOTIN',
            'Accompagnatrice : Sr Sylvie AHOGBONOU',
            'Accompagnatrice : Sr Bernice CHOLE'
        ]],
    ];

    $i=0;
    foreach($groups as $group):
        $side = ($i%2==0)?'left':'right';
        $i++;
    ?>
        <div class="group-card <?php echo $side; ?>">
            <h3><i class="<?php echo $group['icon']; ?>"></i> <?php echo $group['title']; ?></h3>
            <ul>
                <?php foreach($group['members'] as $member): ?>
                    <li><?php echo $member; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>

    <div style="text-align:center;">
        <a href="equipes.php" class="back-btn"><i class="fas fa-arrow-left"></i> Retour aux équipes</a>
    </div>
</main>

<script>
// Animation des cartes venant de gauche/droite
function revealGroups() {
    const cards = document.querySelectorAll('.group-card');
    const windowBottom = window.innerHeight;

    cards.forEach(card => {
        const cardTop = card.getBoundingClientRect().top;
        if (cardTop < windowBottom - 50) {
            card.classList.add('visible');
        }
    });
}

window.addEventListener('scroll', revealGroups);
window.addEventListener('load', revealGroups);
</script>

</body>
</html>
