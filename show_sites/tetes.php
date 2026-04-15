<?php
session_start();
require_once '../config.php';

$success = '';
$error = '';


$id_salle = $_GET['id'];



//  Déconnexion
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session
    header('Location: ../index.php');
    exit();
}



// Récupérer les tetes
$stmt = $pdo->prepare("SELECT * FROM tetes WHERE id_salle = ? ORDER BY nom ASC");
$stmt->execute([$id_salle]);
$tetes = $stmt->fetchAll();


// Récupérer les infos du salle
$stmt = $pdo->prepare("SELECT * FROM salles WHERE id = ?");
$stmt->execute([$id_salle]);
$salle = $stmt->fetch();

if (!$salle) {
    die("Ce salle n'existe pas.");
}
// Récupérer les infos du site
$stmt = $pdo->prepare("SELECT * FROM sites WHERE id = ?");
$stmt->execute([$salle['site_id']]);
$site = $stmt->fetch();



if (isset($_GET['logout']) && $_GET['logout'] == 'true') {  

    session_unset();       
    session_destroy();     
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session
    header('Location: ../index.php');
    exit(); 
}


include('../headerStagaire.php'); 



?>

<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gestion des Têtes </title>
  <link rel="stylesheet" href="../css/tete.css?v=<?= time(); ?>">

</head>

<body>
  <div class="container">
    <!-- En‑tête -->

    <!-- 🔵 MENU GAUCHE : Liste des tetes -->

    <aside class="sidebar">
      <h3>📍 Têtes de cable</h3>
      <ul id="teteList">
        <?php
      $current_letter = '';
      foreach ($tetes as $teteItem):
        $first_letter = strtoupper($teteItem['nom'][0]);

        if ($first_letter !== $current_letter):
          $current_letter = $first_letter;
          echo "<li class='letter-separator'>" . htmlspecialchars($current_letter) . "</li>";
        endif;
    ?>
        <li>
          <a href="info_tetes.php?id=<?= $teteItem['id'] ?>">
            <?= htmlspecialchars($teteItem['nom']) ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </aside>



    <main class="main-content">
      <div class="header">
        <div class="left">
          <button class="back" onclick="history.back()">←</button>
          <div>
            <h1>
              Salle <?= htmlspecialchars($salle['nom']) ?>
            </h1>
            <p>
              Site <?= htmlspecialchars($site['nom']) ?> • <?= htmlspecialchars($site['adresse']) ?>
            </p>
          </div>
        </div>
        <div class="avatar" aria-hidden="true"></div>
      </div>

      <div class="top-bar">
        <div>
        <h2>Têtes de câble</h2>
        <span class="sub">
          <?= htmlspecialchars($salle['nb_tetes']) ?> têtes dispnibles
        </span>
        </div>
        <div >
                <button id="openModal" type="submit"  class="btn btn-primary">+ Ajouter une tête</button>

        </div>
      </div>


      
      <?php if ($success): ?>
      <p class="success">
        <?= $success ?>
      </p>
      <?php endif; ?>
      <?php if ($error): ?>
      <p class="error">
        <?= $error ?>
      </p>
      <?php endif; ?>

      
      <div class="sites-container" id="siteContainer">
        <?php foreach ($tetes as $tete): ?>
        <div class="site-card animate">
          <h3><a href="info_tetes.php?id=<?= $tete['id'] ?>">
             Tête <?= htmlspecialchars($tete['nom']) ?>
            </a></h3>
          
          <p> ID :
            <?= $tete['id_t'] ?>
          </p>
          
          <p> Pole métro :
            <?= $tete['pole_metro'] ?>
          </p>
          <p> Ports utilisées
            <?= $tete['nb_ports'] ?>
          </p>
          
           <span class="<?= $tete['statut'] == 'Actif' ? 'badge-active' : 'badge-maintenance' ?>">
             <?= $tete['statut'] ?>
           </span>

          

          <div class="actions">
           <a href="#" class=" btn-primary" onclick="openEditModal(
              '<?= $tete['id'] ?>',
              '<?= htmlspecialchars($tete['id_t']) ?>',
              '<?= htmlspecialchars($tete['nom']) ?>',
              '<?= htmlspecialchars($tete['pole_metro']) ?>',
              '<?= htmlspecialchars($tete['statut']) ?>',
              '<?= htmlspecialchars($tete['id_salle']) ?>'
          )"> Modifier</a>
          <a href="tetes.php?id=<?= $id_salle ?>&delete_id=<?= $tete['id'] ?>" class="lien">Supprimer</a>
          </div>
          <p>________________________</p>
          <a href="info_tete.php?id=<?= $tete['id'] ?>">Voir détails →</a>
        </div>
        <?php endforeach; ?>
      </div>
  

  







  <div class="summary">
    <div class="summary-item">
      <span class="icon">🟡</span>
      <h4>Navigation du Système</h4>
      <p> Chaque tête de câble affiche plus d'informations, le pôle métro, l'ID et les capacités.</p>
      
    </div>
  </div>
 




    </main>
  </div>

</body>

</html>