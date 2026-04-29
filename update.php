<?php
// 1. Inclusion de la connexion
require_once 'db.php';

// 2. Vérification de l'ID (Sécurité)
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// 3. Récupération des infos de l'étudiant (pour pré-remplir)
$stmtE = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
$stmtE->execute([$id]);
$etudiant = $stmtE->fetch(PDO::FETCH_ASSOC);

// Si l'étudiant n'existe pas en base
if (!$etudiant) {
    header("Location: index.php");
    exit();
}

// 4. Récupération des filières (pour la liste déroulante)
$stmtF = $pdo->query("SELECT * FROM filieres");
$filieres = $stmtF->fetchAll(PDO::FETCH_ASSOC);

// 5. Traitement de la mise à jour (Si le formulaire est soumis)
if (isset($_POST['btn_modifier'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere_id = $_POST['filiere_id'];

    $sql = "UPDATE etudiants SET nom = :nom, prenom = :prenom, filiere_id = :filiere WHERE id = :id";
    $stmtU = $pdo->prepare($sql);
    $stmtU->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':filiere' => $filiere_id,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <h1>Modifier l'Étudiant</h1>

        <form action="" method="POST" id="formAjout">
            <div class="form-group">
                <label>Nom :</label>
                <input type="text" name="nom" id="nom" value="<?php echo htmlspecialchars($etudiant['nom']); ?>">
            </div>

            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="prenom" id="prenom" value="<?php echo htmlspecialchars($etudiant['prenom']); ?>">
            </div>

            <div class="form-group">
                <label>Filière :</label>
                <select name="filiere_id">
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?php echo $f['id']; ?>" <?php echo ($f['id'] == $etudiant['filiere_id']) ? 'selected' : ''; ?>>
                            <?php echo $f['nom']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="btn_modifier">Mettre à jour</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:10px;">Annuler</a>
        </form>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>