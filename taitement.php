<?php
require_once 'connectMysql.php';

// On vérifie si les données sont envoyées
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupération et nettoyage des données
    $nom       = htmlspecialchars($_POST['nom']);
    $email      = htmlspecialchars($_POST['email']);
    $telephone  = htmlspecialchars($_POST['telephone']);
    $message    = htmlspecialchars($_POST['message']);

    try {
        $sql = "INSERT INTO contacts (nom, email, telephone, message) 
                VALUES (:nom, :email, :tel, :msg)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'  => $nom,
            ':email' => $email,
            ':tel'   => $telephone,
            ':msg'   => $message
        ]);

        // On répond avec un succès (important pour le JavaScript)
        http_response_code(200);
        echo "Succès";

    } catch (PDOException $e) {
        http_response_code(500);
        echo "Erreur lors de l'enregistrement";
    }
}
?>