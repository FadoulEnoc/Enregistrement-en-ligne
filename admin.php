<?php
require_once 'connectMysql.php';

try {
    // On récupère tous les inscrits, les plus récents en premier
    $stmt = $pdo->query("SELECT nom, telephone, date_envoi FROM contacts ORDER BY date_envoi DESC");
    $inscrits = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="index.css">
    <style>
        /* Styles spécifiques pour le tableau */
        .dashboard-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            color: #333;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .badge {
            background: #25D366;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <h2>📊 Liste des Inscrits</h2>
        <p>Total : <?php echo count($inscrits); ?> personne(s)</p>

        <table>
            <thead>
                <tr>
                    <th>Nom Complet</th>
                    <th>Téléphone</th>
                    <th>Date d'inscription</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inscrits as $user): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($user['nom']); ?></strong></td>
                    <td><?php echo htmlspecialchars($user['telephone']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($user['date_envoi'])); ?></td>
                    <td>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $user['telephone']); ?>" 
                           target="_blank" class="badge">WhatsApp</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <br>
        <a href="index.html" style="text-decoration: none; color: #007bff;">← Retour au formulaire</a>
    </div>

</body>
</html>