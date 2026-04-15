<?php
require_once('../config.php');
session_start();



//  Déconnexion
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session
    header('Location: ../index.php');
    exit();
}

// Récupération ID du site
$site_id = $_GET['id'] ?? null;
if (!$site_id) {
    die("ID du site manquant.");
}

//  Récupération des salles
$stmt = $pdo->prepare("SELECT * FROM salles WHERE site_id = ? ORDER BY nom ASC");
$stmt->execute([$site_id]);
$salles = $stmt->fetchAll();

//  Récupération infos du site
$stmt = $pdo->prepare("SELECT * FROM sites WHERE id = ?");
$stmt->execute([$site_id]);
$site = $stmt->fetch();
if (!$site) {
    die("Ce site n'existe pas.");
}

//  Capacités et têtes
$total_tetes     = $pdo->query("SELECT SUM(nb_tetes) AS total FROM salles")->fetch()['total'];

//  Inclusion de l'en-tête
include('../headerStagaire.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salles - <?= htmlspecialchars($site['nom']) ?></title>
    <link rel="stylesheet" href="../css/salles.css?v=<?= time(); ?>">
</head>
<body>

<div class="container">
    <!--  MENU GAUCHE -->
    <aside class="sidebar">
        <h3>📍 Salles</h3>
        <ul id="salleList">
            <?php
            $current_letter = '';
            foreach ($salles as $salleItem):
                $first_letter = strtoupper($salleItem['nom'][0]);
                if ($first_letter !== $current_letter):
                    $current_letter = $first_letter;
                    echo "<p class='letter-separator'>" . htmlspecialchars($current_letter) . "</p>";
                endif;
            ?>
            <li>
                <a href="tetes.php?id=<?= $salleItem['id'] ?>">
                    <?= htmlspecialchars($salleItem['nom']) ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <!--  CONTENU PRINCIPAL -->
    <main class="main-content">
        <div class="header">
            <div class="left">
                <span class="back">&larr;</span>
                <div>
                    <h1><?= htmlspecialchars($site['nom']) ?></h1>
                    <p><?= htmlspecialchars($site['adresse']) ?></p>
                </div>
            </div>
            <div class="right">
                <span class="<?= $site['statut'] == 'Actif' ? 'badge-active' : 'badge-maintenance' ?>">
                    <?= htmlspecialchars($site['statut']) ?>
                </span>
                <span class="icon">🏢</span>
            </div>
        </div>

        <div class="top-bar">
            <h2>Salles Techniques</h2>
            <span class="sub"><?= htmlspecialchars($site['nb_salles']) ?></span>
        </div>

        <div class="sites-container" id="siteContainer">
            <?php foreach ($salles as $salle): ?>
                <div class="site-card animate">
                    <h3>
                        <a href="tetes.php?id=<?= $salle['id'] ?>">
                            <?= htmlspecialchars($salle['nom']) ?>
                        </a>
                    </h3>
                    <p>Têtes de câble : <?= htmlspecialchars($salle['nb_tetes']) ?></p>

                    <?php
                    switch ($site['statut']) {
                        case 'Principale': $badgeClass = 'badge-principale'; break;
                        case 'Secondaire': $badgeClass = 'badge-secondaire'; break;
                        case 'Distribution': $badgeClass = 'badge-distribution'; break;
                        default: $badgeClass = 'badge-default';
                    }
                    ?>
                    <span class="<?= $badgeClass ?>">
                        <?= htmlspecialchars($site['statut']) ?>
                    </span>
                    <p>________________________</p>
                    <a href="tete.php?id=<?= $salle['id'] ?>">Voir les têtes →</a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 📊 Résumé -->
        <div class="summary">
            <div class="summary-item">
                <span class="icon">🏢</span>
                <p>Salles Principales</p>
                <strong></strong>
            </div>
            <div class="summary-item">
                <span class="icon">🟡</span>
                <p>Têtes de Câble</p>
                <strong><?= $total_tetes ?></strong>
            </div>
        </div>
    </main>
</div>

</body>
</html>
