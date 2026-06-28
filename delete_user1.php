<?php
// delete_user.php

if (isset($_POST['delete_id'])) {
    // Récupérer l'ID de l'utilisateur à supprimer
    $id = $_POST['delete_id'];

    // Inclure le fichier de connexion à la base de données
    require_once 'index11.php';

    // Requête pour supprimer l'utilisateur avec l'ID spécifié
    $sql = "DELETE FROM admin WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        // Rediriger vers la page principale après la suppression
        header("Location: users1.php");
        exit;
    } else {
        echo "Erreur lors de la suppression de l'utilisateur : " . $conn->error;
    }

    // Fermer la connexion à la base de données
    $conn->close();
}
?>