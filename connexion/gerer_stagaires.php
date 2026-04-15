<?php
require_once('../config.php');
session_start();
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}


// Vérifier si l'stagaire est connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

$error = '';
$success = '';

// Ajouter un stagaire
if (isset($_POST['add_stagaire'])) {
    $nom = trim($_POST['nom']);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $password = trim($_POST['password']);
    $numero = trim($_POST['numero_telephone']);
    $cin = trim($_POST['cin']);

    if ($nom && $email && $password && $numero && $cin) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO stagaires (nom, email, password, numero_telephone, cin) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$nom, $email, $hashedPassword, $numero, $cin])) {
            $success = 'stagaire ajouté avec succès.';
        } else {
            $error = 'Erreur SQL : ' . implode(', ', $stmt->errorInfo());
        }
    } else {
        $error = 'Tous les champs sont obligatoires.';
    }
}

// Modifier un stagaire
if (isset($_POST['update_stagaire'])) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $numero = $_POST['numero_telephone'];
    $cin = $_POST['cin'];

    $stmt = $pdo->prepare("UPDATE stagaires SET nom = ?, email = ?, numero_telephone = ?, cin = ? WHERE id = ?");
    if ($stmt->execute([$nom, $email, $numero, $cin, $id])) {
         $_SESSION['success'] = 'stagaire mis à jour.';
        header('Location: gerer_stagaires.php'); // 🔁 redirige sans ?edit_id
        $success = 'stagaire mis à jour.';
    } else {
        $error = 'Erreur lors de la mise à jour.';
    }
}

// Supprimer un stagaire
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM stagaires WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'stagaire supprimé.';
    } else {
        $error = 'Erreur lors de la suppression.';
    }
}

// Liste des stagaires
$stagaires = $pdo->query("SELECT * FROM stagaires")->fetchAll();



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
    <meta charset="UTF-8">
    <title>Gérer les stagaires</title>
    <link rel="stylesheet" href="./css/gerer_stagaires.css?v=<?= time(); ?>">
</head>
<body>

<section>
<h2>Gérer les stagaires</h2>

<?php if ($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>

<!-- Ajouter un stagaire -->
<div class="form-container">
    <h3>Ajouter un stagaire</h3>
    <form action="gerer_stagaires.php" method="POST">
        <input type="number" name="cin" placeholder="CIN" required>
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="numero_telephone" placeholder="Téléphone" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit" name="add_stagaire" class="glowing-button">Ajouter</button>
    </form>
</div>



<!-- Tableau des stagaires -->
<h3>Liste des stagaires</h3>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>CIN</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Date Création</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($stagaires as $a): ?>
        <tr>
            <td><?= $a['id'] ?></td>
            <td><?= htmlspecialchars($a['cin']) ?></td>
            <td><?= htmlspecialchars($a['nom']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td><?= htmlspecialchars($a['numero_telephone']) ?></td>
            <td><?= $a['date_creation'] ?></td>
            <td class="actions">
                <a href="?edit_id=<?= $a['id'] ?>" class="lien">Modifier</a>
                <a href="?delete_id=<?= $a['id'] ?>" onclick="return confirm('Confirmer la suppression ?')" class="lien">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Formulaire de modification -->
<?php if (isset($_GET['edit_id'])): ?>
    <?php
        $stmt = $pdo->prepare("SELECT * FROM stagaires WHERE id = ?");
        $stmt->execute([$_GET['edit_id']]);
        $stagaire = $stmt->fetch();
    ?>
    <?php if ($stagaire): ?>
    <div class="form-container">
        <h3>Modifier un stagaire</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $stagaire['id'] ?>">
            <input type="number" name="cin" value="<?= htmlspecialchars($stagaire['cin']) ?>" required>
            <input type="text" name="nom" value="<?= htmlspecialchars($stagaire['nom']) ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($stagaire['email']) ?>" required>
            <input type="text" name="numero_telephone" value="<?= htmlspecialchars($stagaire['numero_telephone']) ?>" required>
            <button type="submit" name="update_stagaire" class="glowing-button">Mettre à jour</button>
        </form>
    </div>
    <?php endif; ?>
<?php endif; ?>
</section>
</body>
</html>
