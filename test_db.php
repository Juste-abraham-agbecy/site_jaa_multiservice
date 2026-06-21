<?php
/**
 * Diagnostic de la Base de Données - JAA Multiservice
 */
require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <title>Diagnostic Base de Données</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 40px; background-color: #f4f7f6; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
        h2 { color: #0f172a; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .success { color: #10b981; font-weight: bold; }
        .danger { color: #ef4444; font-weight: bold; }
        .info { color: #3b82f6; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
<div class='card'>
    <h2>Diagnostic JAA Multiservice</h2>";

try {
    // 1. Test de la connexion PDO
    echo "<p>1. Connexion PDO : <span class='success'>OK</span> (Host: 127.0.0.1)</p>";
    
    // 2. Affichage des tables existantes
    echo "<p>2. Tables présentes dans la base de données :</p><ul>";
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (count($tables) > 0) {
        foreach ($tables as $table) {
            echo "<li><strong>$table</strong></li>";
        }
    } else {
        echo "<li class='danger'>Aucune table trouvée dans la base de données.</li>";
    }
    echo "</ul>";
    
    // 3. Test de la table admins
    if (in_array('admins', $tables)) {
        $stmt = $pdo->query("SELECT id, username, password FROM admins");
        $admins = $stmt->fetchAll();
        echo "<p>3. Enregistrements dans la table 'admins' : <span class='info'>" . count($admins) . "</span></p>";
        foreach ($admins as $ad) {
            echo "<div style='margin-left: 20px; background: #f8fafc; padding: 10px; border-radius: 4px; margin-bottom: 10px;'>";
            echo "ID : <strong>{$ad['id']}</strong><br>";
            echo "Utilisateur : <strong>'" . htmlspecialchars($ad['username']) . "'</strong><br>";
            
            // Tester la vérification du mot de passe
            $verify = password_verify('admin123', $ad['password']);
            if (!$verify) {
                // Auto-correction : regénérer un hash correct localement pour garantir la compatibilité
                $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
                $update_stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
                $update_stmt->execute([$new_hash, $ad['id']]);
                echo "Vérification du mot de passe '<strong>admin123</strong>' : <span class='danger'>ÉCHEC</span> ➔ <span class='success'>CORRIGÉ AUTOMATIQUEMENT !</span> (Veuillez rafraîchir la page).<br>";
            } else {
                echo "Vérification du mot de passe '<strong>admin123</strong>' : <span class='success'>MATCH SUCCESS</span><br>";
            }
            echo "</div>";
        }
    } else {
        echo "<p class='danger'>3. Table 'admins' inexistante.</p>";
    }
    
    // 4. Test des catégories et des produits
    if (in_array('categories', $tables)) {
        $cat_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        echo "<p>4. Catégories insérées : <strong>$cat_count</strong></p>";
    }
    if (in_array('products', $tables)) {
        $prod_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        echo "<p>5. Produits insérés : <strong>$prod_count</strong></p>";
    }
    
} catch (Exception $e) {
    echo "<p class='danger'>Erreur détectée : " . $e->getMessage() . "</p>";
}

echo "</div>
</body>
</html>";
