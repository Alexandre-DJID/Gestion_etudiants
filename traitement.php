<?php
// 1. Inclusion de la connexion à la base de données
require_once 'db.php';

// 2. Vérification de la provenance des données
if (isset($_POST['btn_valider'])) {

    // 3. Récupération et nettoyage des données postées
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere_id = $_POST['filiere_id'];

    // 4. Préparation de la requête SQL (Sécurité maximale)
    $sql = "INSERT INTO etudiants (nom, prenom, id_filiere) VALUES (:nom, :prenom, :filiere_id)";
    $stmt = $conn->prepare($sql);

    // 5. Exécution de la requête avec liaison des paramètres
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':filiere_id' => $filiere_id
    ]);

    // 6. Redirection vers la page d'accueil
    header("Location: index.php");
    exit();
}
?>