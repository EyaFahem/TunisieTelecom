<?php
require_once('../config.php');
session_start();



$success = '';
$error = '';
// Ajouter un salle
if (isset($_POST['add_salle'])) {
    $id_s = trim($_POST['id_s']);
    $nom = trim($_POST['nom']);
    $type = trim($_POST['type']);
    $site_id = $_POST['site_id'];
    

    if ($nom  && $type && $id_s)  {

        $stmt = $pdo->prepare("INSERT INTO salles (id_s, nom, type, site_id) VALUES (?,?,?,?)");
        if ($stmt->execute([$id_s, $nom, $type, $site_id]))  {


          
          // Mettre à jour le nombre de salles
          $update = $pdo->prepare("UPDATE sites SET nb_salles = nb_salles + 1 WHERE id = ?");
          $update->execute([$site_id]);



          $success = 'la salle a ajouté avec succès.';
        } else {
            $error = 'Erreur SQL : ' . implode(', ', $stmt->errorInfo());
        }
    } else {
        $error = 'Tous les champs sont obligatoires.';
    }
}


// Modifier un salle
if (isset($_POST['update_salle'])) {
    $id = $_POST['id'];
    $id_s = $_POST['id_s'];
    $type = $_POST['type'];
    $nom = $_POST['nom'];
    $site_id = $_POST['site_id']; 

    $stmt = $pdo->prepare("UPDATE salles SET id_s = ?, type = ?, nom = ? WHERE id = ?");
    if ($stmt->execute([$id_s, $type, $nom, $id])) {
         $_SESSION['success'] = 'Le salle mis à jour.';
        header('Location: salles.php?id= ' . $site_id);
exit();
 // redirige sans ?edit_id
        $success = 'La salle mis à jour.';
    } else {
        $error = 'Erreur lors de la mise à jour.';
    }
}



// ✅ Suppression salle
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    // Récupérer le site avant suppression
    $stmt = $pdo->prepare("SELECT site_id FROM salles WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if ($row) {
        $site_id = $row['site_id'];
        $pdo->prepare("DELETE FROM salles WHERE id = ?")->execute([$id]);
        $pdo->prepare("UPDATE sites SET nb_salles = nb_salles - 1 WHERE id = ?")
            ->execute([$site_id]);
        header('Location: salles.php?id=' . $site_id);
        exit();
    } else {
        $error = 'Salle introuvable.';
    }
}


// Liste des salles



$site_id = $_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM salles WHERE site_id = ? ORDER BY nom ASC");
$stmt->execute([$site_id]);
$salles = $stmt->fetchAll();




// Récupérer les infos du site
$stmt = $pdo->prepare("SELECT * FROM sites WHERE id = ?");
$stmt->execute([$site_id]);
$site = $stmt->fetch();

if (!$site) {
    die("Ce site n'existe pas.");
}



$stmt = $pdo->query("SELECT SUM(nb_tetes) AS total_tetes FROM salles");
$tetes = $stmt->fetch();
$total_tetes = $tetes['total_tetes'];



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
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>salle Centre Ville</title>
  <link rel="stylesheet" href="../css/salles.css?v=<?= time(); ?>" />
</head>

<body>
  <div class="container">



    <!-- 🔵 MENU GAUCHE : Liste des salles -->

    <aside class="sidebar">
      <h3>📍 Salles</h3>
      <ul id="salleList">
        <?php
      $current_letter = '';
      foreach ($salles as $salleItem):
        $first_letter = strtoupper($salleItem['nom'][0]);

        if ($first_letter !== $current_letter):
          $current_letter = $first_letter;
          echo "<li class='letter-separator'>" . htmlspecialchars($current_letter) . "</li>";
        endif;
        ?>
        <li>
          <a href="tetes.php?id=<?= $salleItem['id'] ?>">
            Salle
            <?= htmlspecialchars($salleItem['nom']) ?>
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
             Site <?= htmlspecialchars($site['nom']) ?>
            </h1>
            <p>
              <?= htmlspecialchars($site['adresse']) ?>
            </p>
          </div>
        </div>
        <div class="right">
          <span class="<?= $site['statut'] == 'Actif' ? 'badge-active' : 'badge-maintenance' ?>">
            <?= $site['statut'] ?>
          </span>
          <span class="icon">🏢</span>
        </div>
      </div>

      <div class="top-bar">
        <div>
        <h2>Salles Techniques</h2>
        <span class="sub">
          <?= htmlspecialchars($site['nb_salles']) ?>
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
        <?php foreach ($salles as $salle): ?>
        <div class="site-card animate">
          <h3><a href="tetes.php?id=<?= $salle['id'] ?>">
              Salle
              <?= htmlspecialchars($salle['nom']) ?>
            </a></h3>
          <p> Têtes de câble :
            <?= $salle['nb_tetes'] ?>
          </p>

          <?php
            switch ($salle['type']) {
                case 'Principale': $badgeClass = 'badge-principale'; break;
                case 'Secondaire': $badgeClass = 'badge-secondaire'; break;
                case 'Distribution': $badgeClass = 'badge-distribution'; break;
                default: $badgeClass = 'badge-default';
            }
            ?>
          <span class="<?= $badgeClass ?>">
            <?= htmlspecialchars($salle['type']) ?>
          </span>



          <div class="actions">
            <a href="#" class=" btn-primary" onclick="openEditModal(
    '<?= $salle['id'] ?>',
    '<?= htmlspecialchars($salle['id_s']) ?>',
    '<?= htmlspecialchars($salle['nom']) ?>',
    '<?= htmlspecialchars($salle['type']) ?>',
    '<?= htmlspecialchars($salle['site_id']) ?>'
)"> Modifier</a>
            <a href="salles.php?id=<?= $site_id ?>&delete_id=<?= $salle['id'] ?>" class="lien">Supprimer</a>
          </div>
          <p>________________________</p>
          <a href="tetes.php?id=<?= $salle['id'] ?>">Voir les têtes →</a>
        </div>
        <?php endforeach; ?>
      </div>







      <!-- … tes cartes ici … -->

     <!-- MODAL UNIQUE POUR AJOUTER UNE SALLE -->
<div id="modal" class="modal" aria-hidden="true">
  <div class="modal__panel" type="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button id="closeModal" class="modal__close" aria-label="Fermer">×</button>
    <h2 id="modalTitle" class="modal__title">Ajouter une nouvelle salle</h2>

    <form id="formTete" method="POST" action="salles.php?id=<?= htmlspecialchars($site_id) ?>">
      <input type="hidden" name="site_id" value="<?= htmlspecialchars($_GET['id']) ?>">

      <div class="field">
        <label for="id_s">Identifiant de la salle</label>
        <input type="text" id="id_s" name="id_s" placeholder="Identifiant de la salle" required>
        <small class="err" data-for="id_s"></small>
      </div>

      <div class="field">
        <label for="nom">Nom de la salle</label>
        <input type="text" id="nom" name="nom" placeholder="Nom" required>
        <small class="err" data-for="nom"></small>
      </div>


        <div class="field">
          <label>Type de salle</label>
          <div class="chips" id="chipstype">
            <input class="chip__input" type="radio" id="type1" name="type" value="Principale" checked>
            <label class="chip" for="type1">Principale</label>

            <input class="chip__input" type="radio" id="type2" name="type" value="Secondaire">
            <label class="chip" for="type2">Secondaire</label>

            <input class="chip__input" type="radio" id="type3" name="type" value="Distribution">
            <label class="chip" for="type3">Distribution</label>

            <input class="chip__input" type="radio" id="type4" name="type" value="backup">
            <label class="chip" for="type4">Backup</label>
          </div>
        </div>

      <div class="actions">
        <button type="button" id="cancel" class="btn btn-ghost">Annuler</button>
        <button type="submit" id="submitBtn" name="add_salle" class="btn btn-primary">Ajouter</button>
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
  ['id_s','nom','type'].forEach(f=>{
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


      <!-- Modifier un salle -->
      
<!-- Formulaire Modification -->
<!-- Modal de modification -->
<div id="editModal" class="modal">
  <div class="modal__panel">
    <button class="modal__close" onclick="closeEditModal()">&times;</button>
    <h2 class="modal__title">Modifier une salle</h2>

    <form method="POST" action="salles.php?id=<?= htmlspecialchars($site) ?>">
      <input type="hidden" name="id" id="edit_id">
      <input type="hidden" name="site_id" id="edit_site_id">

      <div class="field">
        <label>ID Salle</label>
        <input type="text" name="id_s" id="edit_id_s" required>
      </div>

      <div class="field">
        <label>Nom</label>
        <input type="text" name="nom" id="edit_nom" required>
      </div>

      <div class="field">
          <label>Type de salle</label>
          <div class="chips" id="chipstype">
            <input class="chip__input" type="radio" id="edit_type1" name="type" value="Principale" >
            <label class="chip" for="edit_type1">Principale</label>

            <input class="chip__input" type="radio" id="edit_type2" name="type" value="Secondaire">
            <label class="chip" for="edit_type2">Secondaire</label>

            <input class="chip__input" type="radio" id="edit_type3" name="type" value="Distribution">
            <label class="chip" for="edit_type3">Distribution</label>

            <input class="chip__input" type="radio" id="edit_type4" name="type" value="backup">
            <label class="chip" for="edit_type4">Backup</label>
          </div>
        </div>

      <div class="actions">
        <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Annuler</button>
        <button type="submit" name="update_salle" class="btn btn-primary"> Mettre à jour</button>
      </div>
    </form>
  </div>
</div>




<script>
function openEditModal(id, id_s, nom, type, site_id) {
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_id_s').value = id_s;
  document.getElementById('edit_nom').value = nom;
  // Cocher le bon type
  let radios = document.querySelectorAll('#editModal input[name="type"]');
  radios.forEach(r => {
    r.checked = (r.value === type);
  });

  
  document.getElementById('edit_site_id').value = site_id;
  document.getElementById('editModal').classList.add('show');
}

function closeEditModal() {
  document.getElementById('editModal').classList.remove('show');
}
</script>




  <div class="summary">
    <div class="summary-item">
      <span class="icon">🏢</span>
      <p>Salles Principales</p>
      <strong></strong>
    </div>
    
    <div class="summary-item">
      <span class="icon">🟡</span>
      <p>Têtes de Câble</p>
      <strong>
        <?= $total_tetes ?>
      </strong>
    </div>
  </div>


  </main>
  </div>
</body>

</html>