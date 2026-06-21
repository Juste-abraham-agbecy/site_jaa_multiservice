<?php
/**
 * Page d'accueil - JAA Multiservice
 */
$page_title = "Accueil Boutique";
require_once __DIR__ . '/includes/header.php';

// Récupération des articles en vedette pour le Slider
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         WHERE p.is_featured = 1 
                         ORDER BY p.id DESC LIMIT 5");
    $featured_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $featured_products = [];
}

// Récupération de toutes les catégories
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

// Récupération des 8 derniers produits pour la grille
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name, c.slug as category_slug 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         ORDER BY p.id DESC LIMIT 8");
    $latest_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $latest_products = [];
}
?>

    <!-- Hero Slider Section -->
    <section class="hero-section">
        <div class="slider-container">
            <?php if (count($featured_products) > 0): ?>
                <?php foreach ($featured_products as $key => $product): ?>
                    <div class="slide <?php echo $key === 0 ? 'active' : ''; ?>" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');">
                        <div class="slide-overlay"></div>
                        <div class="container slide-content">
                            <span class="product-badge">En Vedette</span>
                            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                            <p><?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?></p>
                            <div style="font-size: 1.8rem; font-weight: 800; margin-bottom: 20px; color: var(--accent);">
                                <?php echo formatPrice($product['price']); ?>
                            </div>
                            <div style="display: flex; gap: 12px;">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" class="btn btn-accent">
                                    <i class="fa-solid fa-eye"></i> Voir l'article
                                </a>
                                <button class="btn btn-primary js-add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fa-solid fa-cart-shopping"></i> Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <!-- Commandes de navigation du Slider -->
                <div class="slider-btn slider-btn-prev"><i class="fa-solid fa-chevron-left"></i></div>
                <div class="slider-btn slider-btn-next"><i class="fa-solid fa-chevron-right"></i></div>
            <?php else: ?>
                <!-- Slide par défaut si aucun produit en vedette -->
                <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600');">
                    <div class="slide-overlay"></div>
                    <div class="container slide-content">
                        <h2>JAA Multiservice</h2>
                        <p>Découvrez notre nouvelle collection exclusive de chaussures, sacs et vêtements de mode pour toute la famille.</p>
                        <a href="#shop" class="btn btn-accent">Visiter la boutique</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Catégories de produits -->
    <section class="container" style="margin-bottom: 48px;">
        <h2 class="section-title">Nos Catégories</h2>
        <div class="categories-grid">
            <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="category-card">
                    <i class="fa-solid <?php echo htmlspecialchars($cat['icon']); ?>"></i>
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Liste d'articles mis en avant défilants (Carousel horizontal) -->
    <section class="container" style="margin-bottom: 64px;">
        <h2 class="section-title">Tendances du Moment</h2>
        <div class="carousel-wrapper">
            <!-- Boutons de contrôle -->
            <button class="slider-btn carousel-btn-prev" style="left: -20px; width: 40px; height: 40px; background: white; color: var(--primary); box-shadow: var(--shadow-sm);"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="slider-btn carousel-btn-next" style="right: -20px; width: 40px; height: 40px; background: white; color: var(--primary); box-shadow: var(--shadow-sm);"><i class="fa-solid fa-chevron-right"></i></button>
            
            <div class="product-carousel">
                <?php foreach ($latest_products as $product): ?>
                    <div class="product-card">
                        <div class="product-img-wrapper">
                            <?php if ($product['is_featured']): ?>
                                <span class="product-badge">Populaire</span>
                            <?php endif; ?>
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            </a>
                        </div>
                        <div class="product-info">
                            <span class="product-cat"><?php echo htmlspecialchars($product['category_name']); ?></span>
                            <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" class="product-name">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                            <div class="product-bottom">
                                <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                                <button class="btn-add-cart js-add-to-cart" data-product-id="<?php echo $product['id']; ?>" title="Ajouter au panier">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Grille des derniers articles -->
    <section class="container" id="shop" style="margin-bottom: 64px;">
        <h2 class="section-title">Dernières Nouveautés</h2>
        <div class="products-grid">
            <?php foreach ($latest_products as $product): ?>
                <div class="product-card">
                    <div class="product-img-wrapper">
                        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                    </div>
                    <div class="product-info">
                        <span class="product-cat"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" class="product-name">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                        <div class="product-bottom">
                            <span class="product-price"><?php echo formatPrice($product['price']); ?></span>
                            <button class="btn-add-cart js-add-to-cart" data-product-id="<?php echo $product['id']; ?>" title="Ajouter au panier">
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
