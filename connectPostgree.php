<?php
$host = "localhost";
$port = "5432";
$db   = "essai";
$user = "postgres";
$pass = "Fadoul@0153193525";

try {
    // Construction de la chaîne de connexion (DSN)
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;";
    
    // Création de l'objet PDO
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
} catch (PDOException $e) {
    // Si la connexion échoue, on arrête tout et on affiche l'erreur
    die("Erreur de connexion à PostgreSQL : " . $e->getMessage());
}
?>