<?php
session_start();
require_once '../config.php';
$id_tete = $_GET['id'];

//  Déconnexion
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    session_unset();
    session_destroy();
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session
    header('Location: ../index.php');
    exit();
}
// Récupérer les tetes
$stmt = $pdo->prepare("SELECT * FROM tetes WHERE id = ?");
$stmt->execute([$id_tete]);
$tete = $stmt->fetch();

$disponibilite =100 -( round(($tete['nb_ports'] * 100) / 24, 2)); // % avec 2 décimale
// Récupérer les infos du salle
$stmt = $pdo->prepare("SELECT * FROM salles WHERE id = ?");
$stmt->execute([$tete['id_salle']]);
$salle = $stmt->fetch();

if (!$salle) {
    die("Ce salle n'existe pas.");
}
// Récupérer les infos du site
$stmt = $pdo->prepare("SELECT * FROM sites WHERE id = ?");
$stmt->execute([$salle['site_id']]);
$site = $stmt->fetch();
include('../headerStagaire.php'); 
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gestion des Têtes – Tête A1</title>
  <link rel="stylesheet" href="../css/info_tetes.css?v=<?= time(); ?>" />
</head>

<body>
  <div class="container">
    <!-- En‑tête -->
    <div class="header">
      <div class="left">
        <button class="back" onclick="history.back()">←</button>
        <div>
          <h1>
            Tête
            <?= htmlspecialchars($tete['nom']) ?>
          </h1>
          <p>
            Site
            <?= htmlspecialchars($site['nom']) ?> • Salle
            <?= htmlspecialchars($salle['nom']) ?>
          </p>
        </div>
      </div>
      <div class="right">
        <span class="<?= $tete['statut'] == 'Actif' ? 'badge-active' : 'badge-maintenance' ?>">
          <?= $tete['statut'] ?>
        </span>

      </div>
    </div>

    <!-- Onglets -->
    <div class="tabs" role="tablist">
      <button class="tab-btn active" data-tab="infos" role="tab" aria-selected="true">Informations générales</button>
      <button class="tab-btn" data-tab="tech" role="tab" aria-selected="false">Détails techniques</button>
      <button class="tab-btn" data-tab="maint" role="tab" aria-selected="false">Maintenance</button>
    </div>

    <!-- TAB 1 : Informations générales -->
    <section class="section card tab" id="tab-infos" style="display:block">
      <div class="grid grid-2">
        <div>
          <h3>Informations de base</h3>
          <div class="kv">
            <table>
              <tr>
                <td>ID de la tête</td>
                <td class="editable" data-field="id_t">
                  <?= htmlspecialchars($tete['id_t']) ?>
                </td>
              </tr>
              <tr>
                <td>Pôle métro</td>
                <td class="editable" data-field="pole_metro">
                  <?= htmlspecialchars($tete['pole_metro']) ?>
                </td>
              </tr>
              <tr>
                <td>Localisation</td>
                <td >
                 Rack <?= htmlspecialchars($tete['rack']) ?> - Position <?= htmlspecialchars($tete['position']) ?> 
                </td>
              </tr>
              <tr>
                <td>Type d’équipement</td>
                <td class="editable" data-field="type_equipement">
                  <?= htmlspecialchars($tete['type_equipement']) ?>
                </td>
              </tr>
            </table>



          </div>
          

        </div>


        <div>
          <h3>Utilisation</h3>
          <div class="kv">
            <table>
              <tr>
                <td>Ports utilisées</td>
                <td  data-field="nb_ports" id="count">
                  <?= htmlspecialchars($tete['nb_ports']) ?>
                </td>
              </tr>
            </table>
            <div>
              <div class="container_cercles">
                <div class="circle" data-id="1">
                  <p>1</p>
                </div>
                <div class="circle" data-id="2">
                  <p>2</p>
                </div>
                <div class="circle" data-id="3">
                  <p>3</p>
                </div>
                <div class="circle" data-id="4">
                  <p>4</p>
                </div>
                <div class="circle" data-id="5">
                  <p>5</p>
                </div>
                <div class="circle" data-id="6">
                  <p>6</p>
                </div>
                <div class="circle" data-id="7">
                  <p>7</p>
                </div>
                <div class="circle" data-id="8">
                  <p>8</p>
                </div>
                <div class="circle" data-id="9">
                  <p>9</p>
                </div>
                <div class="circle" data-id="10">
                  <p>10</p>
                </div>
                <div class="circle" data-id="11">
                  <p>11</p>
                </div>
                <div class="circle" data-id="12">
                  <p>12</p>
                </div>
                <div class="circle" data-id="13">
                  <p>13</p>
                </div>
                <div class="circle" data-id="14">
                  <p>14</p>
                </div>
                <div class="circle" data-id="15">
                  <p>15</p>
                </div>
                <div class="circle" data-id="16">
                  <p>16</p>
                </div>
                <div class="circle" data-id="17">
                  <p>17</p>
                </div>
                <div class="circle" data-id="18">
                  <p>18</p>
                </div>
                <div class="circle" data-id="19">
                  <p>19</p>
                </div>
                <div class="circle" data-id="20">
                  <p>20</p>
                </div>
                <div class="circle" data-id="21">
                  <p>21</p>
                </div>
                <div class="circle" data-id="22">
                  <p>22</p>
                </div>
                <div class="circle" data-id="23">
                  <p>23</p>
                </div>
                <div class="circle" data-id="24">
                  <p>24</p>
                </div>

              </div>



              <script>
                const circles = document.querySelectorAll('.circle');
              const countDisplay = document.getElementById('count');
              let activeCount = 0;
              
              // ⚡ clé unique pour chaque tête
              const storageKey = "activeCircles_" + <?= json_encode($id_tete) ?>;
              
              function updateCount() {
                activeCount = document.querySelectorAll('.circle.active').length;
                countDisplay.textContent = activeCount;
              
                // récupérer les IDs des cercles actifs
                let activeIds = [];
                document.querySelectorAll('.circle.active').forEach(c => {
                  activeIds.push(c.dataset.id);
                });
              
                // sauvegarder avec clé spécifique à cette tête
                localStorage.setItem(storageKey, JSON.stringify(activeIds));
              
                // sauvegarder dans la base via fetch
                fetch(window.location.href, {
                  method: "POST",
                  headers: { "Content-Type": "application/x-www-form-urlencoded" },
                  body: "nb_ports=" + activeCount
                }).then(res => res.text())
                  .then(msg => console.log(msg));
              }
              
             
              
              // restaurer l’état au chargement
              window.addEventListener('load', () => {
                let saved = JSON.parse(localStorage.getItem(storageKey) || "[]");
                saved.forEach(id => {
                  let c = document.querySelector(`.circle[data-id="${id}"]`);
                  if (c) c.classList.add('active');
                });
                updateCount();
              });
              
                              
                             

              </script>
            </div>
          </div>
        </div>
      </div>
   </section>


  <!-- TAB 2 : Détails techniques -->
  <section class="section card tab" id="tab-tech" style="display:none">
    
      <div>
        <h3>Spécifications techniques</h3>
 <div class="kv">
            <table>
              <tbody>
              <tr>
                <td>Détails techniques</td>
                <td class="editable-textarea" data-field="details_techniques">
                  <?= nl2br(htmlspecialchars($tete['details_techniques'])) ?>
                </td>
              </tr>
              </tbody>
            </table>



          </div>
          
        
  </section>

  <!-- TAB 3 : Maintenance (exemple) -->
  <section class="section card tab" id="tab-maint" style="display:none">
    <h3>Maintenance</h3>
    <p class="metric">Prochaine opération : <b>Nettoyage connecteurs</b> — dans <b>3 jours</b>.</p>
    <p class="metric">Dernière inspection : <b>2025‑07‑01</b>. État : <b>Bon</b>.</p>
  </section>

    <!-- Cartes secondaires -->
<div class="section grid grid-3">
  <!-- Card Performance -->
  <div class="card">
    <h3>Performance</h3>
    <div class="kv_card">
    <table>
      <tr>
        <td>Débit moyen</td>
        <td class="editable" data-field="debit_moyen">
          <?= htmlspecialchars($tete['debit_moyen']) ?>
        </td>
      </tr>
      <tr>
        <td>Latence</td>
        <td class="editable" data-field="latence">
          <?= htmlspecialchars($tete['latence']) ?>
        </td>
      </tr>
      <tr>
        <td>Disponibilité</td>
        <td  >
          <?= htmlspecialchars($disponibilite) ?> %
        </td>
      </tr>
    </table>
    </div>
  </div>

  <!-- Card Alertes -->
  <div class="card">
    <h3>Alertes</h3>
    <div class="kv_card">
    <table>
      <tr>
        <td>Dernière maintenance</td>
        <td class="editable" data-field="derniere_maintenance">
          <?= htmlspecialchars($tete['derniere_maintenance']) ?>
        </td>
      </tr>
      <tr>
        <td>État général</td>
        <td class="editable" data-field="etat_generale">
          <?= htmlspecialchars($tete['etat_generale']) ?>
        </td>
      </tr>
    </table>
    </div>
  </div>

  <!-- Card Localisation -->
  <div class="card">
    <h3>Localisation</h3>
    <div class="kv_card">
    <table>
      <tr>
        <td>Rack</td>
        <td class="editable" data-field="rack">
          <?= htmlspecialchars($tete['rack']) ?>
        </td>
      </tr>
      <tr>
        <td>Position</td>
        <td class="editable" data-field="position">
          <?= htmlspecialchars($tete['position']) ?>
        </td>
      </tr>
      <tr>
        <td>Hauteur</td>
        <td class="editable" data-field="hauteur">
          <?= htmlspecialchars($tete['hauteur']) ?>
        </td>
      </tr>
    </table>
    </div>
  </div>
  
</div>

  <div class="footer-space"></div>

  </div>

  <script>
    // Gestion des onglets
    const btns = document.querySelectorAll('.tab-btn');
    const tabs = { infos: document.getElementById('tab-infos'), tech: document.getElementById('tab-tech'), maint: document.getElementById('tab-maint') };
    btns.forEach(btn => btn.addEventListener('click', () => {
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      Object.values(tabs).forEach(el => el.style.display = 'none');
      const key = btn.dataset.tab;
      tabs[key].style.display = 'block';
      // Accessibilité
      btns.forEach(b => b.setAttribute('aria-selected', b === btn ? 'true' : 'false'));
    }));


  </script>
</body>

</html>