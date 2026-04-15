
<?php
session_start();
require_once 'config.php';


// Vérifie si l'utilisateur est stagaire
if (!isset($_SESSION['stagaire_id'])) {               
    header('Location: index.php');
    exit();
}
if (isset($_GET['logout']) && $_GET['logout'] == 'true') {  

    session_unset();       
    session_destroy();  
    setcookie(session_name(), '', time() - 3600, '/'); // supprime le cookie de session   
    header('Location: index.php');
    exit(); 
}


 
?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Réseau Fibre</title>
  <link rel="stylesheet" href="./css_acceuil/acceuilStagaire.css?v=<?= time(); ?>">

</head>
<body>

    <?php include('headerStagaire.php'); ?>

  
  <main>
  <section>
    <h1>Bienvenue sur le Portail Fibre Optique</h1>
    <p>Choisissez une catégorie pour explorer le réseau</p>
  </section>

  

  </main>
</body>
</html>
