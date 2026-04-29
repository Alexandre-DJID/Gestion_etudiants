<?php
// 1. Inclusion de la connexion
require_once 'db.php';

// 2. Vérification de la présence de l'ID dans l'URL
if (isset($_GET['id'])) {
    
    // 3. Récupération de l'ID
    $id_a_supprimer = $_GET['id'];

    // 4. Préparation de la requête de suppression
    $sql = "DELETE FROM etudiants WHERE id = :id";
    $requete = $pdo->prepare($sql);

    // 5. Exécution sécurisée
    $requete->execute([
        ':id' => $id_a_supprimer
    ]);
}

// 6. Redirection immédiate vers l'accueil
header("Location: index.php");
exit();
?>