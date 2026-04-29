<?php
// 1. Inclusion de la connexion
require_once 'db.php';
// 2. Préparation et exécution de la lecture des filières
$requete = $conn->query("SELECT * FROM filieres");
// 3. Stockage des résultats dans un tableau
$filieres = $requete->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Étudiants</title>
    <!-- On lie le fichier CSS comme demandé dans la consigne -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <h1>Ajouter un Étudiant</h1>

        <!-- Formulaire vers traitement.php avec la méthode POST -->
        <form action="traitement.php" method="POST" id="formAjout">
            
            <div class="form-group">
                <label for="nom">Nom :</label>
                <input type="text" name="nom" id="nom" placeholder="Saisir le nom">
            </div>

            <div class="form-group">
                <label for="prenom">Prénom :</label>
                <input type="text" name="prenom" id="prenom" placeholder="Saisir le prénom">
            </div>

            <div class="form-group">
                <label for="filiere">Filière :</label>
                <select name="filiere_id" id="filiere">
                    <option value="">-- Choisir une filière --</option>
                    
                    <?php foreach ($filieres as $filiere): ?>
                        <option value="<?php echo $filiere['id']; ?>">
                            <?php echo $filiere['nom']; ?>
                        </option>
                    <?php endforeach; ?>
                    
                </select>
            </div>

            <button type="submit" name="btn_valider">Enregistrer l'étudiant</button>
        </form>
    </div>

</body>
</html>