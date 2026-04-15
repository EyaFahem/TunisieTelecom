<?php
session_start();
require_once '../config.php';

$success = '';
$error = '';

$id_salle = $_GET['id'];


// Récupérer les infos du salle
$stmt = $pdo->prepare("SELECT * FROM salles WHERE id = ?");
$stmt->execute([$id_salle]);
$salle = $stmt->fetch();

if (!$salle) {
    die("Ce salle n'existe pas.");
}

$id_site = $salle['site_id'];

// Ajouter une tête
if (isset($_POST['add_tete'])) {
    $id_t = trim($_POST['id_t']);
    $nom = trim($_POST['nom']);
    $statut = trim($_POST['statut']);
    $pole_metro = trim($_POST['pole_metro']);
    
    if ($nom && $statut && $id_t && $pole_metro)  {
        // ✅ 6 colonnes -> 6 placeholders
        $stmt = $pdo->prepare("INSERT INTO tetes (id_t, nom, statut, pole_metro, id_salle, id_site) VALUES (?,?,?,?,?,?)");
        
        if ($stmt->execute([$id_t, $nom, $statut, $pole_metro, $id_salle, $id_site])) {
            
            // Mettre à jour le nombre de têtes dans la salle
            $update = $pdo->prepare("UPDATE salles SET nb_tetes = nb_tetes + 1 WHERE id = ?");
            $update->execute([$id_salle]);

            $success = 'La tête a été ajoutée avec succès.';
        } else {
            $error = 'Erreur SQL : ' . implode(', ', $stmt->errorInfo());
        }
    } else {
        $error = 'Tous les champs sont obligatoires.';
    }
}


// Modifier un salle
if (isset($_POST['update_tete'])) {
    $id = $_POST['id'];
    $id_t = $_POST['id_t'];
    $statut = $_POST['statut'];
    $nom = $_POST['nom'];
    $pole_metro = $_POST['pole_metro'];
    $id_salle = $_POST['id_salle']; 
    $stmt = $pdo->prepare("UPDATE tetes SET id_t = ?, nom = ?, statut = ?, pole_metro = ? WHERE id = ?");
      if ($stmt->execute([$id_t, $nom, $statut, $pole_metro, $id]))
 {
         $_SESSION['success'] = 'la tete mis à jour.';
        header('Location: tetes.php?id=' . $id_salle);
       // redirige sans ?edit_id
        $success = 'La tete mis à jour.';
        exit();
    } else {
        $error = 'Erreur lors de la mise à jour.';
    }
}



// ✅ Suppression salle
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // Récupérer le site avant suppression
    $stmt = $pdo->prepare("SELECT id_salle FROM tetes WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if ($row) {
        $id_salle = $row['id_salle'];
        $pdo->prepare("DELETE FROM tetes WHERE id = ?")->execute([$id]);
        $pdo->prepare("UPDATE salles SET nb_tetes = nb_tetes - 1 WHERE id = ?")
            ->execute([$id_salle]);
        header('Location: tetes.php?id=' . $id_salle);
        exit();
    } else {
        $error = 'Tete introuvable.';
    }
}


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



// Vérifie si l'utilisateur est administrateur
if (!isset($_SESSION['admin_id'])) {               
    header('Location: ../index.php');
    exit();
}
if (isset($_GET['logout']) && $_GET['logout'] == 'true') {  

    session_unset();       
    session_destroy();     
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session
    header('Location: ../index.php');
    exit(); 
}


include('../header.php'); 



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
       <!-- … tes cartes ici … -->

     <!-- MODAL UNIQUE POUR AJOUTER UNE SALLE -->
<div id="modal" class="modal" aria-hidden="true">
  <div class="modal__panel" type="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button id="closeModal" class="modal__close" aria-label="Fermer">×</button>
    <h2 id="modalTitle" class="modal__title">Ajouter une nouvelle tête </h2>

    <form id="formTete" method="POST" action="tetes.php?id=<?= htmlspecialchars($id_salle) ?>">
      <input type="hidden" name="id_salle" value="<?= htmlspecialchars($_GET['id']) ?>">

      <div class="field">
        <label for="id_t">ID</label>
        <input type="text" id="id_t" name="id_t" placeholder="ID" required>
        <small class="err" data-for="id_t"></small>
      </div>

      <div class="field">
        <label for="nom">Nom de la tête</label>
        <input type="text" id="nom" name="nom" placeholder="Nom" required>
        <small class="err" data-for="nom"></small>
      </div>
      <div class="field">
        <label for="pole_metro">Pole métro</label>
        <input type="text" id="pole_metro" name="pole_metro" placeholder="Pole métro" required>
        <small class="err" data-for="pole_metro"></small>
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
        <button type="submit" id="submitBtn" name="add_tete" class="btn btn-primary">Ajouter</button>
      </div>
    </form>
  </div>
</div>

<script>
const modal = document.getElementById('modal');
const openBtn = document.getElementById('openModal'); // ton bouton principal pour ouvrir le modal
const closeBtn = document.getElementById('closeModal');
const cancelBtn = document.getElementById('cancel');
const form = document.getElementById('formTete');
const submitBtn = document.getElementById('submitBtn');
const firstField = document.getElementById('id_t');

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
  if(openBtn) openBtn.focus();
}

// Événements
if(openBtn) openBtn.addEventListener('click', openModal);
closeBtn.addEventListener('click', closeModal);
cancelBtn.addEventListener('click', closeModal);
window.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
modal.addEventListener('click', e => { if(e.target === modal) closeModal(); });

// Validation légère
form.addEventListener('submit', e => {
  clearErrors();
  let ok = true;
  ['id_t','nom','pole_metro','statut'].forEach(f=>{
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

<!-- Modal de modification -->
<div id="editModal" class="modal">
  <div class="modal__panel">
    <button class="modal__close" onclick="closeEditModal()">&times;</button>
    <h2 class="modal__title">Modifier une tete</h2>

    <form method="POST" action="tetes.php?id=<?= htmlspecialchars($id_salle) ?>">

      <input type="hidden" name="id" id="edit_id">
      <input type="hidden" name="id_salle" id="edit_id_salle">

      <div class="field">
        <label>ID</label>
        <input type="text" name="id_t" id="edit_id_t" required>
      </div>

      <div class="field">
        <label>Nom</label>
        <input type="text" name="nom" id="edit_nom" required>
      </div>

      <div class="field">
        <label>Pole.metro</label>
        <input type="text" name="pole_metro" id="edit_pole_metro" required>
      </div>

      <div class="field">
          <label>statut</label>
          <div class="chips" id="chipstype">
            <input class="chip__input" type="radio" id="edit_type1" name="statut" value="Actif" >
            <label class="chip" for="edit_type1">Actif</label>

            <input class="chip__input" type="radio" id="edit_type2" name="statut" value="Maintenance">
            <label class="chip" for="edit_type2">Maintenance</label>

            
          </div>
        </div>

      <div class="actions">
        <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Annuler</button>
        <button type="submit" name="update_tete" class="btn btn-primary"> Mettre à jour</button>
      </div>
    </form>
  </div>
</div>




<script>
function openEditModal(id, id_t, nom, pole_metro, statut, id_salle) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_id_t').value = id_t;
  document.getElementById('edit_nom').value = nom;
  document.getElementById('edit_pole_metro').value = pole_metro;
  // Cocher le bon type
  let radios = document.querySelectorAll('#editModal input[name="statut"]');
  radios.forEach(r => {
    r.checked = (r.value === statut);
  });
  

  
  document.getElementById('edit_id_salle').value = id_salle;
  document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
  document.getElementById('editModal').classList.remove('show');
}
</script>



  <div class="summary">
    <div class="summary-item">
      <span class="icon">🟡</span>
      <h4>Navigation du Système</h4>
      <p>Chaque tête de câble affiche plus d'informations, le pôle métro, l'ID et les capacités.</p>
      
    </div>
  </div>
 




    </main>
  </div>

</body>

</html>