<?php

// définition des paramètres de connexion
$host = "localhost";
$user = "root";
$password = "";
$dbname = "gestion_etudiants";


try {
    // création de la connexion via l'objet PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);

    // configuration des erreurs
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
} catch(PDOException $e) {
    //  gestion de l'échec de connexion
    echo "Connection failed: " . $e->getMessage();
}
?>