<?php
// 1. Inclusion de la connexion
require_once 'db.php';
// 2. Préparation et exécution de la lecture des filières
$requete = $conn->query("SELECT * FROM filieres");
// 3. Stockage des résultats dans un tableau
$filieres = $requete->fetchAll(PDO::FETCH_ASSOC);
// 4. Préparation de la requête avec Jointure (Partie 8.1)
$sql_select = "SELECT etudiants.id, etudiants.nom, etudiants.prenom, filieres.nom AS nom_filiere 
               FROM etudiants 
               INNER JOIN filieres ON etudiants.id_filiere = filieres.id";

// 5. Exécution de la requête
$requete_etudiants = $conn->query($sql_select);

// 6. Récupération des résultats
$liste_etudiants = $requete_etudiants->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Étudiants</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="container">
        <div class="card-block">
            <h1>Ajouter un Étudiant</h1>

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

        <div class="card-block card-block--list">
            <h2>Liste des Étudiants</h2>

            <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Filière</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($liste_etudiants as $le): ?>
                <tr>
                    <td><?php echo htmlspecialchars($le['nom']); ?></td>
                    <td><?php echo htmlspecialchars($le['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($le['nom_filiere']); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $le['id']; ?>" class="btn-edit">Modifier</a>
                        <a href="delete.php?id=<?php echo $le['id']; ?>" class="btn-delete">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
    <script src="assets/js/script.js"></script>

</body>
</html>