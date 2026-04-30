<?php
// 1. Inclusion de la connexion
require_once 'db.php';

// 2. Vérification de la présence de l'ID
if (isset($_GET['id'])) {
    $id_a_supprimer = $_GET['id'];

    // 3. Préparation (Utilisation de $conn !)
    $sql = "DELETE FROM etudiants WHERE id = :id";
    $requete = $conn->prepare($sql);

    // 4. Exécution
    $requete->execute([
        ':id' => $id_a_supprimer
    ]);
}

// 5. Redirection
header("Location: index.php");
exit(); // Toujours arrêter le script après une redirection
?>