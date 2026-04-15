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
// Vérifie si l'utilisateur est stagaire
if (!isset($_SESSION['stagaire_id'])) {               
    header('Location: ../index.php');
    exit();
}
// Obtenir la liste des sites
$stmt = $pdo->query("SELECT * FROM sites ORDER BY nom ASC");
$sites = $stmt->fetchAll();

if (isset($_GET['logout']) && $_GET['logout'] == 'true') {  

    session_unset();       
    session_destroy();    
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session 
    header('Location: ../index.php');
    exit(); 
}
include('../headerStagaire.php'); 
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../css/sites.css?v=<?= time(); ?>">
</head>

<body>

  <div class="container">



    <!-- 🔵 MENU GAUCHE : Liste des sites -->
    <aside class="sidebar">
      <h3>📍 Sites</h3>
      <ul id="siteList">
        <?php
      $current_letter = '';
      foreach ($sites as $siteItem):
        $first_letter = strtoupper($siteItem['nom'][0]);

        if ($first_letter !== $current_letter):
          $current_letter = $first_letter;
          echo "<p class='letter-separator'>" . htmlspecialchars($current_letter) . "</p>";
        endif;
    ?>
        <li>
          <a href="salles.php?id=<?= $siteItem['id'] ?>">
            <?= htmlspecialchars($siteItem['nom']) ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </aside>




    <!-- 🔵 ZONE PRINCIPALE -->
    <main class="main-content">



      <div class="titre">
        <h1>Gestion des Sites - Sfax</h1>
      </div>

      <div class="sites-container" id="siteContainer">
        <?php foreach ($sites as $site): ?>
        <div class="site-card animate">
          <h3><a href="salles.php?id=<?= $site['id'] ?>">
              <?= htmlspecialchars($site['nom']) ?>
            </a></h3>
          <p>📍
            <?= htmlspecialchars($site['adresse']) ?>
          </p>
          <p>
            <?= htmlspecialchars($site['nb_salles']) ?> salles
          </p>
          <span class="<?= $site['statut'] == 'Actif' ? 'badge-active' : 'badge-maintenance' ?>">
            <?= $site['statut'] ?>
          </span>
        </div>
        <?php endforeach; ?>
      </div>

      <script>
        document.addEventListener("DOMContentLoaded", () => {
          const cards = document.querySelectorAll('.site-card');
          cards.forEach((card, index) => {
            setTimeout(() => {
              card.classList.add('animate');
            }, index * 100);
          });
        });

      </script>
    </main>
  </div>
  <script>
    document.querySelectorAll('.btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const item = btn.parentElement;
        item.classList.toggle('active');
      });
    });
  </script>
</body>

</html>