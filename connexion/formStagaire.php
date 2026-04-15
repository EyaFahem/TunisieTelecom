<?php
require_once('../config.php');
session_start();
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

$error = '';
$success = '';

// Ajouter un stagaire
if (isset($_POST['add_stagaire'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $numero = trim($_POST['numero_telephone']);
    $cin = trim($_POST['cin']);

    if ($nom && $email && $password && $numero && $cin) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO stagaires (nom, email, password, numero_telephone, cin) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nom, $email, $hashedPassword, $numero, $cin])) {
            $success = 'stagaire  ajouté avec succès.';
        } else {
            $error = 'Erreur SQL : ' . implode(', ', $stmt->errorInfo());
        }
    } else {
        $error = 'Tous les champs sont obligatoires.';
    }
}


?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Inscription Stagaire </title>
  <link rel="stylesheet" href="./css/formStagaire.css?v=<?= time(); ?>">
  
</head>
<body>
  <div class="container">
    <div class="card">
      <div class="left">
        <h1>Page d'inscription</h1>
      </div>

      <div class="preview">
        <!--  Donc, écris dans action le chemin exact vers ton script PHP qui gère l’inscription. 
          action="" signifie que le formulaire sera envoyé vers la page actuelle car code php mawjoud fi nafs page -->
        <form action="" method="POST" onsubmit="return verifierEmail();">
            <label for="cin">CIN :</label>
            <input type="text" id="cin" name="cin" required>

            <label for="nom">Nom complet :</label>
            <input type="text" id="nom" name="nom" required>

            <label for="email">Adresse email :</label>
            <input type="email" id="email" name="email" required>

            <label for="numero_telephone">Numero de telephone :</label>
            <input type="number" id="numero_telephone" name="numero_telephone" required>

            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">Confirmer le mot de passe :</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <button type="submit" name="add_stagaire" >Créer le compte</button>
        </form>
      </div>




    </div>

  </div>

   <script>
        function verifierEmail() {
            const emailAutorise = /^[a-zA-Z]+\.[a-zA-Z]+@stagairetunisietelecom\.tn$/; // prenom.nom@tt.tn
            const emailSaisi = document.getElementById("email").value.trim();
            if ( !emailAutorise.test(emailSaisi)) {
                alert("Adresse email non autorisée. Veuillez utiliser l'email administrateur.");
                return false; // Empêche l'envoi du formulaire
            }
            return true; // Envoi du formulaire
        }

    </script>

</body>
</html>





