<?php
/**
 * Page Produit Détaillée - JAA Multiservice
 */
require_once __DIR__ . '/config.php';

// Récupération de l'identifiant de produit
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE p.id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        // Redirection si le produit n'existe pas
        header("Location: " . SITE_URL);
        exit;
    }
    
    // Récupération des articles similaires (même catégorie, hors article actuel)
    $stmt_sim = $pdo->prepare("SELECT p.*, c.name as category_name 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.category_id = ? AND p.id != ? 
                               ORDER BY RAND() LIMIT 4");
    $stmt_sim->execute([$product['category_id'], $product['id']]);
    $related_products = $stmt_sim->fetchAll();
    
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

$page_title = $product['name'];
require_once __DIR__ . '/includes/header.php';
?>

    <main class="container" style="margin-bottom: 64px; min-height: 70vh;">
        <!-- Fil d'ariane / breadcrumb -->
        <div style="margin-top: 24px; font-size: 0.9rem; color: var(--text-muted);">
            <a href="<?php echo SITE_URL; ?>" style="color: var(--text-muted);"><i class="fa-solid fa-house"></i> Accueil</a>
            <span style="margin: 0 8px;">/</span>
            <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $product['category_slug']; ?>" style="color: var(--text-muted);">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a>
            <span style="margin: 0 8px;">/</span>
            <span style="color: var(--primary); font-weight: 500;"><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <!-- Détail Produit Grid -->
        <div class="detail-grid">
            <!-- Image -->
            <div class="detail-img-container">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <!-- Infos -->
            <div class="detail-info">
                <span class="detail-cat"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <h1 class="detail-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="detail-price"><?php echo formatPrice($product['price']); ?></div>
                
                <div class="detail-desc">
                    <h3 style="font-family: var(--font-heading); color: var(--primary); margin-bottom: 12px; font-size: 1.1rem;">Description de l'article :</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <!-- Formulaire d'ajout au panier -->
                <form action="cart.php" method="POST" style="margin-top: 16px;">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px;">
                        <label for="quantity" style="font-weight: 600; color: var(--primary);">Quantité :</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="100" class="form-control" style="width: 80px; text-align: center;">
                    </div>

                    <div class="detail-actions">
                        <button type="submit" class="btn btn-accent btn-lg" style="flex-grow: 1; padding: 16px 24px; font-size: 1.05rem;">
                            <i class="fa-solid fa-cart-plus"></i> Ajouter au panier
                        </button>
                        <button type="button" class="btn btn-primary js-add-to-cart" data-product-id="<?php echo $product['id']; ?>" style="padding: 16px; width: 56px;">
                            <i class="fa-solid fa-heart" style="font-size: 1.2rem;"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Articles Similaires -->
        <?php if (count($related_products) > 0): ?>
            <section style="margin-top: 80px;">
                <h2 class="section-title">Articles Similaires</h2>
                <div class="products-grid">
                    <?php foreach ($related_products as $sim): ?>
                        <div class="product-card">
                            <div class="product-img-wrapper">
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $sim['id']; ?>">
                                    <img src="<?php echo htmlspecialchars($sim['image_url']); ?>" alt="<?php echo htmlspecialchars($sim['name']); ?>">
                                </a>
                            </div>
                            <div class="product-info">
                                <span class="product-cat"><?php echo htmlspecialchars($sim['category_name']); ?></span>
                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $sim['id']; ?>" class="product-name">
                                    <?php echo htmlspecialchars($sim['name']); ?>
                                </a>
                                <div class="product-bottom">
                                    <span class="product-price"><?php echo formatPrice($sim['price']); ?></span>
                                    <button class="btn-add-cart js-add-to-cart" data-product-id="<?php echo $sim['id']; ?>" title="Ajouter au panier">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
