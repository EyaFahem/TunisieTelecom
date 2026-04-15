<?php
session_start();
require_once 'config.php';

$error = '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Vérifier d'abord si l'utilisateur est admin
    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérifier ensuite si l'utilisateur est stagiaire
    $sql = "SELECT * FROM stagaires WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $stagaire = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['password'])) {
        // Connexion admin
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: acceuil.php");
        exit();

    } elseif ($stagaire && password_verify($password, $stagaire['password'])) {
        // Connexion stagiaire
        $_SESSION['stagaire_logged_in'] = true;
        $_SESSION['stagaire_id'] = $stagaire['id'];
        header("Location: acceuilStagaire.php");
        exit();

    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fibre Optique TT</title>
    <link rel="stylesheet" href="./css_acceuil/index.css?v=<?= time(); ?>">
</head>
<body>


<div class="login-container">
    <h2>Connexion</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="email" name="email" placeholder="Adresse e-mail" value="<?= htmlspecialchars($email) ?>" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore inscrit ?</p>
    <p>
        <a href="./connexion/formAdmin.php">Inscrivez-vous en tant qu'Administrateur</a><br>
        <a href="./connexion/formStagaire.php">Inscrivez-vous en tant que Stagiaire</a>
    </p>
</div>

<footer>
    <p class="signature">Eya ELFAHEM</p>
    <p>Élève ingénieur en informatique<br>📧 eya.elfahem@ensi-uma.tn</p>
</footer>

</body>
</html>
