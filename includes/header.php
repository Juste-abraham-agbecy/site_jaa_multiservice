<?php
/**
 * Layout En-tête - JAA Multiservice
 */
require_once __DIR__ . '/../config.php';

// Récupération des catégories pour la navigation
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
    $nav_categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $nav_categories = [];
}

// Calcul de la quantité totale d'articles dans le panier
$total_qty = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $total_qty += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " - " . SITE_NAME : SITE_NAME; ?></title>
    <!-- FontAwesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS principal -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>

    <!-- Barre de navigation -->
    <header>
        <div class="container nav-container">
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>" class="logo">
                <i class="fa-solid fa-store"></i>
                JAA <span>Multiservice</span>
            </a>

            <!-- Menu Principal -->
            <nav class="nav-menu">
                <a href="<?php echo SITE_URL; ?>" class="nav-link <?php echo !isset($current_cat_slug) && basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    Accueil
                </a>
                
                <?php foreach ($nav_categories as $cat): ?>
                    <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>" 
                       class="nav-link <?php echo isset($current_cat_slug) && $current_cat_slug == $cat['slug'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Actions (Recherche & Panier) -->
            <div class="nav-actions">
                <!-- Panier -->
                <a href="<?php echo SITE_URL; ?>/cart.php" class="cart-icon" title="Voir le panier">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span class="cart-count"><?php echo $total_qty; ?></span>
                </a>
                
                <!-- Bouton Admin -->
                <a href="<?php echo SITE_URL; ?>/admin/login.php" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.9rem;" title="Administration">
                    <i class="fa-solid fa-lock"></i> Admin
                </a>

                <!-- Hamburger pour Mobile -->
                <div class="menu-toggle">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
    </header>
