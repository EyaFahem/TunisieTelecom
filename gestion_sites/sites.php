<?php
require_once('../config.php');
session_start();

// ✅ Vérification admin AVANT toute action
if (!isset($_SESSION['admin_id'])) {               
    header('Location: ../index.php');
    exit();
}

// ✅ Déconnexion
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {  
    $_SESSION = [];
    session_unset();       
    session_destroy();  
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session   
    header('Location: ../index.php');
    exit(); 
}

$success = '';
$error = '';

// Ajouter un site
if (isset($_POST['add_sites'])) {
    $id_s = trim($_POST['id_s']);
    $nom = trim($_POST['nom']);
    $adresse = trim($_POST['adresse']);
    $statut = trim($_POST['statut']);

    if ($id_s && $nom && $adresse && $statut) {
        $stmt = $pdo->prepare("INSERT INTO sites (id_s, nom, adresse, statut) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$id_s, $nom, $adresse, $statut])) {
            $success = 'Le site a été ajouté avec succès.';
        } else {
            $error = 'Erreur SQL : ' . implode(', ', $stmt->errorInfo());
        }
    } else {
        $error = 'Tous les champs sont obligatoires.';
    }
}

// ✅ Modifier un site
if (isset($_POST['update_site'])) {
    $id = intval($_POST['id']);
    $id_s = trim($_POST['id_s']);
    $adresse = trim($_POST['adresse']);
    $statut = trim($_POST['statut']);
    $nom = trim($_POST['nom']);

    $stmt = $pdo->prepare("UPDATE sites SET id_s = ?, adresse = ?, statut = ?, nom = ? WHERE id = ?");
    if ($stmt->execute([$id_s, $adresse, $statut, $nom, $id])) {
        $_SESSION['success'] = 'Le site a été mis à jour.';
        header('Location: sites.php');
        exit();
    } else {
        $error = 'Erreur lors de la mise à jour.';
    }
}

if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // Supprimer les salles liées
    $stmt = $pdo->prepare("DELETE FROM salles WHERE site_id = ?");
    $stmt->execute([$id]);

    // Supprimer les têtes liées
    $stmt = $pdo->prepare("DELETE FROM tetes WHERE id_site = ?");
    $stmt->execute([$id]);

    // Enfin, supprimer le site
    $stmt = $pdo->prepare("DELETE FROM sites WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Le site et ses éléments liés ont été supprimés.';
    } else {
        $error = 'Erreur lors de la suppression.';
    }
}

// Récupération des sites
$stmt = $pdo->query("SELECT * FROM sites ORDER BY nom ASC");
$sites = $stmt->fetchAll();

include('../header.php'); 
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
    Site <?= htmlspecialchars($siteItem['nom']) ?>
  </a>
</li>
<?php endforeach; ?>
</ul>
</aside>




<!-- 🔵 ZONE PRINCIPALE -->
<main class="main-content">


<div>
  <div class="titre">
    <h1>Gestion des Sites - Sfax</h1>
  </div>
  <div class="right">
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
    <?php foreach ($sites as $site): ?>
    <div class="site-card animate">
      <h3><a href="salles.php?id=<?= $site['id'] ?>">
         Site <?= htmlspecialchars($site['nom']) ?>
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


      <div class="actions">
        <a href="#" class="btn-primary" onclick="openEditModal(
  '<?= $site['id'] ?>',
  '<?= htmlspecialchars($site['id_s']) ?>',
  '<?= htmlspecialchars($site['nom']) ?>',
  '<?= htmlspecialchars($site['statut']) ?>',
  '<?= htmlspecialchars($site['adresse']) ?>'
)">Modifier</a>
        <a href="?delete_id=<?= $site['id'] ?>" onclick="return confirm('Confirmer la suppression ?')"
          class="lien">Supprimer</a>
      </div>


    </div>
    <?php endforeach; ?>
  </div>
    
   <!-- Modal Ajouter -->
<div id="modal" class="modal" aria-hidden="true">
  <div class="modal__panel" statut="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button id="closeModal" class="modal__close" aria-label="Fermer">×</button>
    <h2 id="modalTitle">Ajouter un nouveau site</h2>

    <form id="formTete" method="POST" action="sites.php">
      <div class="field">
        <label for="id_s">Identifiant du site</label>
        <input type="text" id="id_s" name="id_s" required>
        <small class="err" data-for="id_s"></small>
      </div>
      <div class="field">
        <label for="nom">Nom du site</label>
        <input type="text" id="nom" name="nom" required>
        <small class="err" data-for="nom"></small>
      </div>
      <div class="field">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" required>
        <small class="err" data-for="adresse"></small>
      </div>
        <div class="field">
          <label>Statut</label>
          <div class="chips" id="chipstype">
            <input class="chip__input" type="radio" id="type1" name="statut" value="Actif" checked>
            <label class="chip" for="type1">Actif</label>

            <input class="chip__input" type="radio" id="type2" name="statut" value="Maintenance">
            <label class="chip" for="type2">Maintenance</label>

           
          </div>
        </div>
      <div class="actions">
        <button type="button" id="cancel" class="btn btn-ghost">Annuler</button>
        <button type="submit" name="add_sites" id="submitBtn" class="btn btn-primary">Ajouter</button>
      </div>
    </form>
  </div>
</div>

<script>
  const modal = document.getElementById('modal');
  const openBtn = document.getElementById('openModal');
  const closeBtn = document.getElementById('closeModal');
  const cancelBtn = document.getElementById('cancel');
  const form = document.getElementById('formTete');
  const submitBtn = document.getElementById('submitBtn');
  const firstField = document.getElementById('id_s');

  // Ouvrir modal
  function openModal() {
    modal.classList.add('show');
    modal.removeAttribute('aria-hidden');
    setTimeout(() => firstField.focus(), 50);
  }

  // Fermer modal
  function closeModal() {
    document.activeElement.blur();
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    form.reset();
    openBtn.focus();
  }

  openBtn.addEventListener('click', openModal);
  closeBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);
  window.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
  modal.addEventListener('click', e => { if(e.target === modal) closeModal(); });

  // Validation légère
  form.addEventListener('submit', e => {
    clearErrors();
    let ok = true;
    ['id_s','nom','adresse','statut'].forEach(f=>{
      if(!form[f].value.trim()) { setErr(f,'Ce champ est requis'); ok=false; }
    });
    if(!ok) e.preventDefault();
  });

  function setErr(name,msg){
    const s = document.querySelector(`.err[data-for="${name}"]`);
    if(s) s.textContent=msg;
  }
  function clearErrors(){
    document.querySelectorAll('.err').forEach(s=>s.textContent='');
  }
</script>



   
<!-- MODAL EDIT SITE -->
<div id="editModal" class="modal" aria-hidden="true">
  <div class="modal__panel">
    <button class="modal__close" onclick="closeEditModal()">&times;</button>
    <h2 class="modal__title">Modifier un site</h2>

    <form method="POST">
      <input type="hidden" name="id" id="edit_id">

      <div class="field">
        <label>ID Site</label>
        <input type="text" name="id_s" id="edit_id_s" required>
      </div>

      <div class="field">
        <label>Nom</label>
        <input type="text" name="nom" id="edit_nom" required>
      </div>

      <div class="field">
        <label>Adresse</label>
        <input type="text" name="adresse" id="edit_adresse" required>
      </div>
      <div class="field">
          <label>Statut</label>
          <div class="chips" id="chipstype">
            <input class="chip__input" type="radio" id="edit_type1" name="statut" value="Actif" checked>
            <label class="chip" for="edit_type1">Actif</label>

            <input class="chip__input" type="radio" id="edit_type2" name="statut" value="Maintenance">
            <label class="chip" for="edit_type2">Maintenance</label>

           
          </div>
        </div>
      

      <div class="actions">
        <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Annuler</button>
        <button type="submit" name="update_site" class="btn btn-primary">Mettre à jour</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditModal(id, id_s, nom, statut, adresse) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_id_s').value = id_s;
  document.getElementById('edit_nom').value = nom;
  // Cocher le bon type
  let radios = document.querySelectorAll('#editModal input[name="statut"]');
  radios.forEach(r => {
    r.checked = (r.value === statut);
  });

  document.getElementById('edit_adresse').value = adresse;

  const modal = document.getElementById('editModal');
  modal.classList.add('show');
  modal.setAttribute('aria-hidden', 'false');
}

function closeEditModal() {
  const modal = document.getElementById('editModal');
  modal.classList.remove('show');
  modal.setAttribute('aria-hidden', 'true');
}
</script>

<div class="summary">
    
    
    <div class="summary-item">
      <span class="icon">🟡</span>
      <h4>Navigation du Système</h4>
      <p>Cliquez sur un site pour voir ses salles techniques, puis sur une salle pour voir les têtes de câble.<br> Chaque tête de câble affiche plus d'informations, le pôle métro, l'ID et les capacités.</p>
      
    </div>
  </div>
 
</main>
</div>
</body>

</html>