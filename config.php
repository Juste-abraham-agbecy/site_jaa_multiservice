<?php
/**
 * Fichier de configuration et de connexion à la base de données
 * Projet: JAA Multiservice E-commerce
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = '';
$db_name = 'jaa_multiservice';

try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    // Vérification de l'existence des tables (si la base existe mais est vide)
    $setup_needed = false;
    try {
        $check = $pdo->query("SELECT COUNT(*) FROM admins");
        if ($check->fetchColumn() == 0) {
            $setup_needed = true;
        }
    } catch (PDOException $table_error) {
        // La table admins n'existe pas encore
        $setup_needed = true;
    }
    
    if ($setup_needed) {
        $sql_file = __DIR__ . '/database.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            $pdo->exec($sql);
        }
    }
} catch (PDOException $e) {
    // Si la base n'existe pas du tout, on tente de l'auto-créer à partir de database.sql
    try {
        $temp_pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        $sql_file = __DIR__ . '/database.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            $temp_pdo->exec($sql);
            
            // Reconnexion avec la base de données maintenant créée
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } else {
            die("Erreur de connexion : " . $e->getMessage() . "<br>Veuillez créer la base de données '" . htmlspecialchars($db_name) . "' et y importer le fichier SQL.");
        }
    } catch (PDOException $ex) {
        die("Erreur d'initialisation de la base de données : " . $ex->getMessage());
    }
}

// Configuration globale du site
define('SITE_NAME', 'JAA Multiservice');
define('SITE_URL', 'http://localhost/jaa-multiservice');
define('CURRENCY', '€'); // Symbole de la devise

// Initialiser le panier en session s'il n'existe pas
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/**
 * Formate un prix pour l'affichage
 * @param float $price
 * @return string
 */
function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' ' . CURRENCY;
}

/**
 * Sécurise les entrées utilisateurs contre les failles XSS
 * @param string $data
 * @return string
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Génère un jeton CSRF pour les formulaires sécurisés
 * @return string
 */
function getCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Valide un jeton CSRF
 * @param string $token
 * @return bool
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
