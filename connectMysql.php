<?php
$host = "localhost";
$db   = "essai"; 
$user = "root";           
$pass = "";               

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    
    $pdo = new PDO($dsn, $user, $pass, [
        // La correction est ici : ERRMODE_EXCEPTION
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    
    // Optionnel : décommente la ligne suivante pour tester si ça marche
    // echo "Connexion réussie !";

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>